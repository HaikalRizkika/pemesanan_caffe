<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pelanggan::withCount('penjualans');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%")
                  ->orWhere('kota', 'like', "%{$search}%");
            });
        }

        // Filter by kota
        if ($request->has('kota') && $request->kota) {
            $query->where('kota', $request->kota);
        }

        $pelanggans = $query->latest()->paginate(15);
        $kotaList = Pelanggan::whereNotNull('kota')->distinct()->pluck('kota')->sort();

        // Statistics
        $totalPelanggan = Pelanggan::count();
        $totalPenjualan = Pelanggan::withCount('penjualans')->get()->sum('penjualans_count');

        return view('pelanggan.index', compact('pelanggans', 'kotaList', 'totalPelanggan', 'totalPenjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:255|unique:pelanggans,kode',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:10',
            'catatan' => 'nullable|string',
        ]);

        Pelanggan::create($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load('penjualans');
        return view('pelanggan.show', compact('pelanggan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:255|unique:pelanggans,kode,' . $pelanggan->id,
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:10',
            'catatan' => 'nullable|string',
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        try {
            // Check if pelanggan has penjualans
            $penjualansCount = $pelanggan->penjualans()->count();
            if ($penjualansCount > 0) {
                return redirect()->route('pelanggan.index')
                    ->with('error', 'Pelanggan "' . $pelanggan->nama . '" tidak dapat dihapus karena masih memiliki ' . $penjualansCount . ' transaksi penjualan!');
            }

            $pelangganName = $pelanggan->nama;
            $pelanggan->delete();

            return redirect()->route('pelanggan.index')
                ->with('success', 'Pelanggan "' . $pelangganName . '" berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Gagal menghapus pelanggan: ' . $e->getMessage());
        }
    }
}
