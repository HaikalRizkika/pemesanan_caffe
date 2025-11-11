<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Jenis;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Barang::with(['jenis', 'supplier']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter by jenis
        if ($request->has('jenis_id') && $request->jenis_id) {
            $query->where('jenis_id', $request->jenis_id);
        }

        // Filter by supplier
        if ($request->has('supplier_id') && $request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by stock status
        if ($request->has('stok_status')) {
            if ($request->stok_status == 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($request->stok_status == 'habis') {
                $query->where('stok', '<=', 0);
            }
        }

        $barangs = $query->latest()->paginate(10);
        $jenis = Jenis::all();
        $suppliers = Supplier::all();

        return view('barang.index', compact('barangs', 'jenis', 'suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenis = Jenis::all();
        $suppliers = Supplier::all();
        return view('barang.create', compact('jenis', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:barangs,kode|max:255',
            'nama' => 'required|max:255',
            'jenis_id' => 'nullable|exists:jenis,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $imageName = time() . '_' . Str::slug($request->nama) . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/barang', $imageName);
            $validated['gambar'] = $imageName;
        }

        Barang::create($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        $barang->load(['jenis', 'supplier']);
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        $jenis = Jenis::all();
        $suppliers = Supplier::all();
        return view('barang.edit', compact('barang', 'jenis', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:barangs,kode,' . $barang->id . '|max:255',
            'nama' => 'required|max:255',
            'jenis_id' => 'nullable|exists:jenis,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($barang->gambar) {
                Storage::delete('public/barang/' . $barang->gambar);
            }

            $image = $request->file('gambar');
            $imageName = time() . '_' . Str::slug($request->nama) . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/barang', $imageName);
            $validated['gambar'] = $imageName;
        }

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        try {
            // Check if barang is used in detail penjualan
            if ($barang->detailPenjualans()->count() > 0) {
                return redirect()->route('barang.index')
                    ->with('error', 'Barang tidak dapat dihapus karena masih digunakan dalam transaksi penjualan!');
            }

            // Delete image if exists
            if ($barang->gambar) {
                Storage::delete('public/barang/' . $barang->gambar);
            }

            $barangName = $barang->nama;
            $barang->delete();

            return redirect()->route('barang.index')
                ->with('success', 'Barang "' . $barangName . '" berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('barang.index')
                ->with('error', 'Gagal menghapus barang: ' . $e->getMessage());
        }
    }
}
