<?php

namespace App\Http\Controllers;

use App\Models\KategoriPelajaran;
use App\Http\Requests\StoreKategoriPelajaranRequest;
use App\Http\Requests\UpdateKategoriPelajaranRequest;
use Illuminate\Http\Request;

class KategoriPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriPelajaran::query();
        
        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('kategori', 'like', "%{$search}%");
        }
        
        $kategoriPelajaran = $query->orderBy('kategori', 'asc')->paginate(10);
        
        return view('kategori-pelajaran.index', compact('kategoriPelajaran'));
    }

    public function create()
    {
        return view('kategori-pelajaran.create');
    }

    public function store(StoreKategoriPelajaranRequest $request)
    {
        KategoriPelajaran::create($request->validated());
        
        return redirect()->route('kategori-pelajaran.index')
            ->with('success', 'Kategori pelajaran berhasil ditambahkan.');
    }

    public function show(KategoriPelajaran $kategoriPelajaran)
    {
        $kategoriPelajaran->loadCount('mataPelajaran');
        
        return view('kategori-pelajaran.show', compact('kategoriPelajaran'));
    }

    public function edit(KategoriPelajaran $kategoriPelajaran)
    {
        return view('kategori-pelajaran.edit', compact('kategoriPelajaran'));
    }

    public function update(UpdateKategoriPelajaranRequest $request, KategoriPelajaran $kategoriPelajaran)
    {
        $kategoriPelajaran->update($request->validated());
        
        return redirect()->route('kategori-pelajaran.index')
            ->with('success', 'Kategori pelajaran berhasil diperbarui.');
    }

    public function destroy(KategoriPelajaran $kategoriPelajaran)
    {
        // Cek jika kategori digunakan di mata pelajaran
        if ($kategoriPelajaran->mataPelajaran()->count() > 0) {
            return redirect()->route('kategori-pelajaran.index')
                ->with('error', 'Kategori pelajaran tidak dapat dihapus karena masih digunakan di mata pelajaran.');
        }
        
        $kategoriPelajaran->delete();
        
        return redirect()->route('kategori-pelajaran.index')
            ->with('success', 'Kategori pelajaran berhasil dihapus.');
    }
}