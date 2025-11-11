<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Supplier::withCount('barangs');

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

        $suppliers = $query->latest()->paginate(15);
        $kotaList = Supplier::whereNotNull('kota')->distinct()->pluck('kota')->sort();

        // Statistics
        $totalSupplier = Supplier::count();
        $totalBarang = Supplier::withCount('barangs')->get()->sum('barangs_count');

        return view('supplier.index', compact('suppliers', 'kotaList', 'totalSupplier', 'totalBarang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:10',
            'catatan' => 'nullable|string',
        ]);

        Supplier::create($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        $supplier->load('barangs');
        return view('supplier.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:10',
            'catatan' => 'nullable|string',
        ]);

        $supplier->update($validated);

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        try {
            // Check if supplier has barangs
            $barangsCount = $supplier->barangs()->count();
            if ($barangsCount > 0) {
                return redirect()->route('supplier.index')
                    ->with('error', 'Supplier "' . $supplier->nama . '" tidak dapat dihapus karena masih memiliki ' . $barangsCount . ' barang!');
            }

            $supplierName = $supplier->nama;
            $supplier->delete();

            return redirect()->route('supplier.index')
                ->with('success', 'Supplier "' . $supplierName . '" berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('supplier.index')
                ->with('error', 'Gagal menghapus supplier: ' . $e->getMessage());
        }
    }
}
