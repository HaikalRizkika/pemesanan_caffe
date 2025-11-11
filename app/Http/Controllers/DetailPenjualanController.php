<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Barang;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DetailPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = DetailPenjualan::with(['penjualan.pelanggan', 'barang']);

        // Filter by penjualan
        if ($request->has('penjualan_id') && $request->penjualan_id) {
            $query->where('penjualan_id', $request->penjualan_id);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('penjualan', function($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%");
            })->orWhereHas('barang', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        $detailPenjualans = $query->latest()->paginate(15);
        $penjualans = Penjualan::with('pelanggan')->latest()->get();

        return view('detail-penjualan.index', compact('detailPenjualans', 'penjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $penjualanId = $request->penjualan_id;
        $penjualan = $penjualanId ? Penjualan::with('pelanggan')->findOrFail($penjualanId) : null;
        $barangs = Barang::where('stok', '>', 0)->get();
        $penjualans = Penjualan::with('pelanggan')->latest()->get();

        return view('detail-penjualan.create', compact('penjualan', 'barangs', 'penjualans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'penjualan_id' => 'required|exists:penjualans,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'diskon_persen' => 'nullable|numeric|min:0|max:100',
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);

        // Check stock availability
        if ($barang->stok < $validated['jumlah']) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $barang->stok])->withInput();
        }

        $hargaSatuan = $barang->harga;

        // Calculate discount
        $diskonPersen = $validated['diskon_persen'] ?? 0;

        // Apply percentage discount
        $totalSetelahDiskon = $hargaSatuan * $validated['jumlah'] * (1 - $diskonPersen / 100);

        // Ensure total doesn't go below 0
        $totalSetelahDiskon = max(0, $totalSetelahDiskon);

        DB::beginTransaction();
        try {
            // Create detail penjualan
            $detailPenjualan = DetailPenjualan::create([
                'penjualan_id' => $validated['penjualan_id'],
                'barang_id' => $validated['barang_id'],
                'jumlah' => $validated['jumlah'],
                'harga_satuan' => $hargaSatuan,
                'diskon_persen' => $diskonPersen,
            ]);

            // Update stock
            $barang->decrement('stok', $validated['jumlah']);

            // Update total penjualan
            $penjualan = Penjualan::findOrFail($validated['penjualan_id']);
            $penjualan->increment('total', $totalSetelahDiskon);

            DB::commit();

            return redirect()->route('penjualan.detail', $penjualan->id)
                ->with('success', 'Detail penjualan berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(DetailPenjualan $detailPenjualan)
    {
        return redirect()->route('penjualan.detail', $detailPenjualan->penjualan_id);
    }

    /**
     * Show penjualan with all details
     */
    public function showPenjualan(Penjualan $penjualan)
    {
        $penjualan->load(['pelanggan', 'detailPenjualans.barang']);
        return view('detail-penjualan.show', compact('penjualan'));
    }

    /**
     * Print receipt for penjualan
     */
    public function print(Penjualan $penjualan)
    {
        $penjualan->load(['pelanggan', 'detailPenjualans.barang']);

        $pdf = Pdf::loadView('detail-penjualan.print', compact('penjualan'));
        return $pdf->download('struk-penjualan-' . $penjualan->kode . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DetailPenjualan $detailPenjualan)
    {
        $detailPenjualan->load(['penjualan', 'barang']);
        $barangs = Barang::where('stok', '>', 0)->orWhere('id', $detailPenjualan->barang_id)->get();
        return view('detail-penjualan.edit', compact('detailPenjualan', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DetailPenjualan $detailPenjualan)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'diskon_persen' => 'nullable|numeric|min:0|max:100',
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);
        $oldJumlah = $detailPenjualan->jumlah;
        $oldSubtotal = $detailPenjualan->subtotal;
        $oldBarangId = $detailPenjualan->barang_id;

        // Check stock if barang changed or jumlah increased
        if ($oldBarangId != $validated['barang_id']) {
            if ($barang->stok < $validated['jumlah']) {
                return back()->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $barang->stok])->withInput();
            }
        } elseif ($validated['jumlah'] > $oldJumlah) {
            $neededStock = $validated['jumlah'] - $oldJumlah;
            if ($barang->stok < $neededStock) {
                return back()->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $barang->stok])->withInput();
            }
        }

        $hargaSatuan = $barang->harga;

        // Calculate discount
        $diskonPersen = $validated['diskon_persen'] ?? 0;

        // Apply percentage discount
        $newTotalSetelahDiskon = $hargaSatuan * $validated['jumlah'] * (1 - $diskonPersen / 100);

        // Ensure total doesn't go below 0
        $newTotalSetelahDiskon = max(0, $newTotalSetelahDiskon);

        DB::beginTransaction();
        try {
            // Restore old stock if barang changed
            if ($oldBarangId != $validated['barang_id']) {
                $oldBarang = Barang::findOrFail($oldBarangId);
                $oldBarang->increment('stok', $oldJumlah);
                $barang->decrement('stok', $validated['jumlah']);
            } else {
                // Adjust stock based on jumlah difference
                $stockDiff = $validated['jumlah'] - $oldJumlah;
                if ($stockDiff > 0) {
                    $barang->decrement('stok', $stockDiff);
                } else {
                    $barang->increment('stok', abs($stockDiff));
                }
            }

            // Update detail penjualan
            $detailPenjualan->update([
                'barang_id' => $validated['barang_id'],
                'jumlah' => $validated['jumlah'],
                'harga_satuan' => $hargaSatuan,
                'diskon_persen' => $diskonPersen,
            ]);

            // Update total penjualan
            $penjualan = $detailPenjualan->penjualan;
            $totalDiff = $newTotalSetelahDiskon - $detailPenjualan->total_setelah_diskon;
            $penjualan->increment('total', $totalDiff);

            DB::commit();

            return redirect()->route('penjualan.detail', $penjualan->id)
                ->with('success', 'Detail penjualan berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetailPenjualan $detailPenjualan)
    {
        DB::beginTransaction();
        try {
            $penjualan = $detailPenjualan->penjualan;
            $barang = $detailPenjualan->barang;

            // Restore stock
            $barang->increment('stok', $detailPenjualan->jumlah);

            // Calculate total for deletion
            $totalToDecrement = $detailPenjualan->harga_satuan * $detailPenjualan->jumlah * (1 - $detailPenjualan->diskon_persen / 100);
            // Update total penjualan
            $penjualan->decrement('total', $totalToDecrement);

            // Delete detail
            $detailPenjualanName = $barang->nama . ' (' . $detailPenjualan->jumlah . ' pcs)';
            $detailPenjualan->delete();

            DB::commit();

            return redirect()->route('penjualan.detail', $penjualan->id)
                ->with('success', 'Detail penjualan "' . $detailPenjualanName . '" berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}
