<?php

namespace App\Http\Controllers;

use App\Models\JenisKegiatan;
use App\Http\Requests\StoreJenisKegiatanRequest;
use App\Http\Requests\UpdateJenisKegiatanRequest;
use Illuminate\Http\Request;

class JenisKegiatanController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisKegiatan::query();
        
        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('jeniskegiatan', 'like', "%{$search}%");
        }
        
        $jenisKegiatan = $query->orderBy('jeniskegiatan', 'asc')->paginate(10);
        
        return view('jenis-kegiatan.index', compact('jenisKegiatan'));
    }

    public function create()
    {
        return view('jenis-kegiatan.create');
    }

    public function store(StoreJenisKegiatanRequest $request)
    {
        JenisKegiatan::create($request->validated());
        
        return redirect()->route('jenis-kegiatan.index')
            ->with('success', 'Jenis kegiatan berhasil ditambahkan.');
    }

    public function show(JenisKegiatan $jenisKegiatan)
    {
        $jenisKegiatan->loadCount('kalenderAkademik');
        
        return view('jenis-kegiatan.show', compact('jenisKegiatan'));
    }

    public function edit(JenisKegiatan $jenisKegiatan)
    {
        return view('jenis-kegiatan.edit', compact('jenisKegiatan'));
    }

    public function update(UpdateJenisKegiatanRequest $request, JenisKegiatan $jenisKegiatan)
    {
        $jenisKegiatan->update($request->validated());
        
        return redirect()->route('jenis-kegiatan.index')
            ->with('success', 'Jenis kegiatan berhasil diperbarui.');
    }

    public function destroy(JenisKegiatan $jenisKegiatan)
    {
        // Cek jika jenis kegiatan digunakan di kalender akademik
        if ($jenisKegiatan->kalenderAkademik()->count() > 0) {
            return redirect()->route('jenis-kegiatan.index')
                ->with('error', 'Jenis kegiatan tidak dapat dihapus karena masih digunakan di kalender akademik.');
        }
        
        $jenisKegiatan->delete();
        
        return redirect()->route('jenis-kegiatan.index')
            ->with('success', 'Jenis kegiatan berhasil dihapus.');
    }
}