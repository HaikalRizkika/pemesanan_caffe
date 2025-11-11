<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Jenis::withCount('barangs');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%");
        }

        $jenis = $query->latest()->paginate(15);

        // Statistics
        $totalJenis = Jenis::count();
        $totalBarang = Jenis::withCount('barangs')->get()->sum('barangs_count');

        return view('jenis.index', compact('jenis', 'totalJenis', 'totalBarang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis,nama',
        ]);

        Jenis::create($validated);

        return redirect()->route('jenis.index')
            ->with('success', 'Jenis berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jenis $jenis)
    {
        $jenis->load('barangs');
        return view('jenis.show', compact('jenis'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jenis $jenis)
    {
        return view('jenis.edit', compact('jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jenis $jenis)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis,nama,' . $jenis->id,
        ]);

        $jenis->update($validated);

        return redirect()->route('jenis.index')
            ->with('success', 'Jenis berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jenis $jenis)
    {
        try {
            // Check if jenis has barangs
            if ($jenis->barangs()->count() > 0) {
                return redirect()->route('jenis.index')
                    ->with('error', 'Jenis tidak dapat dihapus karena masih memiliki barang!');
            }

            $jenisName = $jenis->nama;
            $jenis->delete();

            return redirect()->route('jenis.index')
                ->with('success', 'Jenis "' . $jenisName . '" berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('jenis.index')
                ->with('error', 'Gagal menghapus jenis: ' . $e->getMessage());
        }
    }
}
