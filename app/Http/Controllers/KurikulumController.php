<?php

namespace App\Http\Controllers;

use App\Models\Kurikulum;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Http\Requests\StoreKurikulumRequest;
use App\Http\Requests\UpdateKurikulumRequest;
use Illuminate\Http\Request;

class KurikulumController extends Controller
{
    public function index(Request $request)
    {
        $query = Kurikulum::with(['tahunAjaran', 'kelas', 'mataPelajaran']);
        
        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereHas('tahunAjaran', function($q) use ($search) {
                      $q->where('tahunajaran', 'like', "%{$search}%");
                  })
                  ->orWhereHas('kelas', function($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  })
                  ->orWhereHas('mataPelajaran', function($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode', 'like', "%{$search}%");
                  });
        }
        
        // Filter tahun ajaran
        if ($request->has('tahun_ajaran') && !empty($request->tahun_ajaran)) {
            $query->where('id_tahunajaran', $request->tahun_ajaran);
        }
        
        // Filter kelas
        if ($request->has('kelas') && !empty($request->kelas)) {
            $query->where('id_kelas', $request->kelas);
        }
        
        $kurikulum = $query->orderBy('id_tahunajaran', 'desc')->paginate(10);
        $tahunAjaranList = TahunAjaran::orderBy('tahunajaran', 'desc')->get();
        $kelasList = Kelas::orderBy('nama', 'asc')->get();
        
        return view('kurikulum.index', compact('kurikulum', 'tahunAjaranList', 'kelasList'));
    }

    public function create()
    {
        $tahunAjaranList = TahunAjaran::orderBy('tahunajaran', 'desc')->get();
        $kelasList = Kelas::orderBy('nama', 'asc')->get();
        $mataPelajaranList = MataPelajaran::with('kategori')->orderBy('nama', 'asc')->get();
        
        return view('kurikulum.create', compact('tahunAjaranList', 'kelasList', 'mataPelajaranList'));
    }

    public function store(StoreKurikulumRequest $request)
    {
        // Cek duplikasi
        $exists = Kurikulum::where('id_tahunajaran', $request->id_tahunajaran)
                          ->where('id_kelas', $request->id_kelas)
                          ->where('id_mapel', $request->id_mapel)
                          ->exists();
        
        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data kurikulum untuk kombinasi tahun ajaran, kelas, dan mata pelajaran ini sudah ada.');
        }
        
        Kurikulum::create($request->validated());
        
        return redirect()->route('kurikulum.index')
            ->with('success', 'Kurikulum berhasil ditambahkan.');
    }

    public function show(Kurikulum $kurikulum)
    {
        $kurikulum->load(['tahunAjaran', 'kelas', 'mataPelajaran']);
        
        return view('kurikulum.show', compact('kurikulum'));
    }

    public function edit(Kurikulum $kurikulum)
    {
        $tahunAjaranList = TahunAjaran::orderBy('tahunajaran', 'desc')->get();
        $kelasList = Kelas::orderBy('nama', 'asc')->get();
        $mataPelajaranList = MataPelajaran::with('kategori')->orderBy('nama', 'asc')->get();
        
        return view('kurikulum.edit', compact('kurikulum', 'tahunAjaranList', 'kelasList', 'mataPelajaranList'));
    }

    public function update(UpdateKurikulumRequest $request, Kurikulum $kurikulum)
    {
        // Cek duplikasi (kecuali data yang sedang diedit)
        $exists = Kurikulum::where('id_tahunajaran', $request->id_tahunajaran)
                          ->where('id_kelas', $request->id_kelas)
                          ->where('id_mapel', $request->id_mapel)
                          ->where('id', '!=', $kurikulum->id)
                          ->exists();
        
        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data kurikulum untuk kombinasi tahun ajaran, kelas, dan mata pelajaran ini sudah ada.');
        }
        
        $kurikulum->update($request->validated());
        
        return redirect()->route('kurikulum.index')
            ->with('success', 'Kurikulum berhasil diperbarui.');
    }

    public function destroy(Kurikulum $kurikulum)
    {
        $kurikulum->delete();
        
        return redirect()->route('kurikulum.index')
            ->with('success', 'Kurikulum berhasil dihapus.');
    }
}