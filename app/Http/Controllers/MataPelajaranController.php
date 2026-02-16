<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\KategoriPelajaran;
use App\Http\Requests\StoreMataPelajaranRequest;
use App\Http\Requests\UpdateMataPelajaranRequest;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MataPelajaran::with('kategori');
        
        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhereHas('kategori', function($q) use ($search) {
                      $q->where('kategori', 'like', "%{$search}%");
                  });
        }
        
        // Filter kategori
        if ($request->has('kategori') && !empty($request->kategori)) {
            $query->where('id_kategori', $request->kategori); // ✅ pakai id_kategori
        }
        
        $mataPelajaran = $query->orderBy('kode', 'asc')->paginate(10);
        $kategoriList = KategoriPelajaran::orderBy('kategori', 'asc')->get();
        
        return view('mata-pelajaran.index', compact('mataPelajaran', 'kategoriList'));
    }

    public function create()
    {
        $kategoriList = KategoriPelajaran::orderBy('kategori', 'asc')->get();
        
        return view('mata-pelajaran.create', compact('kategoriList'));
    }

    public function store(StoreMataPelajaranRequest $request)
    {
        MataPelajaran::create([
            'kode'        => $request->kode,
            'nama'        => $request->nama,
            'id_kategori' => $request->id_kategori, // ✅ konsisten
        ]);
    
        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(UpdateMataPelajaranRequest $request, MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->update([
            'kode'        => $request->kode,
            'nama'        => $request->nama,
            'id_kategori' => $request->id_kategori, // ✅ konsisten
        ]);
        
        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function show(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->load(['kategori', 'jadwalPelajaran', 'kurikulum']);
        
        return view('mata-pelajaran.show', compact('mataPelajaran'));
    }

    public function edit(MataPelajaran $mataPelajaran)
    {
        $kategoriList = KategoriPelajaran::orderBy('kategori', 'asc')->get();
        
        return view('mata-pelajaran.edit', compact('mataPelajaran', 'kategoriList'));
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        // Cek jika mata pelajaran digunakan di jadwal atau kurikulum
        if ($mataPelajaran->jadwalPelajaran()->count() > 0 || $mataPelajaran->kurikulum()->count() > 0) {
            return redirect()->route('mata-pelajaran.index')
                ->with('error', 'Mata pelajaran tidak dapat dihapus karena masih digunakan di jadwal atau kurikulum.');
        }
        
        $mataPelajaran->delete();
        
        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
