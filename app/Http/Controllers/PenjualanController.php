<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Penjualan::with(['pelanggan', 'detailPenjualans']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhereHas('pelanggan', function($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('tanggal_dari') && $request->tanggal_dari) {
            $query->where('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->has('tanggal_sampai') && $request->tanggal_sampai) {
            $query->where('tanggal', '<=', $request->tanggal_sampai);
        }

        // Filter by pelanggan
        if ($request->has('pelanggan_id') && $request->pelanggan_id) {
            $query->where('pelanggan_id', $request->pelanggan_id);
        }

        $penjualans = $query->latest('tanggal')->latest('created_at')->paginate(15);
        $pelanggans = Pelanggan::all();

        // Statistics
        $totalPenjualan = Penjualan::where('status', 'selesai')->sum('total');
        $totalPending = Penjualan::where('status', 'pending')->count();
        $totalSelesai = Penjualan::where('status', 'selesai')->count();

        return view('penjualan.index', compact('penjualans', 'pelanggans', 'totalPenjualan', 'totalPending', 'totalSelesai'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = Pelanggan::all();
        return view('penjualan.create', compact('pelanggans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:penjualans,kode|max:255',
            'tanggal' => 'required|date',
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'catatan' => 'nullable|string',
        ]);

        $penjualan = Penjualan::create([
            'kode' => $validated['kode'],
            'tanggal' => $validated['tanggal'],
            'pelanggan_id' => $validated['pelanggan_id'] ?? null,
            'total' => 0,
            'status' => 'pending',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('penjualan.show', $penjualan->id)
            ->with('success', 'Penjualan berhasil dibuat! Silakan tambahkan detail penjualan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['pelanggan', 'detailPenjualans.barang']);
        return redirect()->route('penjualan.detail', $penjualan->id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penjualan $penjualan)
    {
        $pelanggans = Pelanggan::all();
        return view('penjualan.edit', compact('penjualan', 'pelanggans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $penjualan)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:penjualans,kode,' . $penjualan->id . '|max:255',
            'tanggal' => 'required|date',
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'status' => 'required|in:pending,selesai,batal',
            'catatan' => 'nullable|string',
        ]);

        $penjualan->update($validated);

        return redirect()->route('penjualan.index')
            ->with('success', 'Penjualan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penjualan $penjualan)
    {
        try {
            // Check if penjualan has details
            if ($penjualan->detailPenjualans->count() > 0) {
                return redirect()->route('penjualan.index')
                    ->with('error', 'Penjualan tidak dapat dihapus karena memiliki detail penjualan!');
            }

            $penjualanName = $penjualan->kode;
            $penjualan->delete();

            return redirect()->route('penjualan.index')
                ->with('success', 'Penjualan "' . $penjualanName . '" berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('penjualan.index')
                ->with('error', 'Gagal menghapus penjualan: ' . $e->getMessage());
        }
    }

    /**
     * Update status penjualan
     */
    public function updateStatus(Request $request, Penjualan $penjualan)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,selesai,batal',
        ]);

        $penjualan->update(['status' => $validated['status']]);

        return redirect()->back()
            ->with('success', 'Status penjualan berhasil diperbarui!');
    }
}
