<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use App\Http\Requests\StoreJadwalPelajaranRequest;
use App\Http\Requests\UpdateJadwalPelajaranRequest;
use Illuminate\Http\Request;

class JadwalPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalPelajaran::with(['tahunAjaran', 'kelas', 'mataPelajaran', 'guru']);
        
        // Untuk guru, hanya tampilkan jadwal yang dia ajar
        if (auth()->user()->role === 'guru') {
            $query->where('id_guru', auth()->id());
        }
        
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
                  })
                  ->orWhereHas('guru', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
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
        
        // Filter hari
        if ($request->has('hari') && !empty($request->hari)) {
            $query->where('hari', $request->hari);
        }
        
        $jadwalPelajaran = $query->orderBy('hari')
                                ->orderBy('jamke')
                                ->paginate(10);
        
        $tahunAjaranList = TahunAjaran::orderBy('tahunajaran', 'desc')->get();
        $kelasList = Kelas::orderBy('nama', 'asc')->get();
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        
        return view('jadwal-pelajaran.index', compact('jadwalPelajaran', 'tahunAjaranList', 'kelasList', 'hariList'));
    }

    public function create()
    {
        $tahunAjaranList = TahunAjaran::orderBy('tahunajaran', 'desc')->get();
        $kelasList = Kelas::orderBy('nama', 'asc')->get();
        $mataPelajaranList = MataPelajaran::with('kategori')->orderBy('nama', 'asc')->get();
        $guruList = User::where('role', 'guru')->orderBy('name', 'asc')->get();
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        
        return view('jadwal-pelajaran.create', compact('tahunAjaranList', 'kelasList', 'mataPelajaranList', 'guruList', 'hariList'));
    }

    public function store(StoreJadwalPelajaranRequest $request)
    {
        // Cek konflik jadwal
        $conflict = JadwalPelajaran::where('id_tahunajaran', $request->id_tahunajaran)
                                  ->where('id_kelas', $request->id_kelas)
                                  ->where('hari', $request->hari)
                                  ->where(function($q) use ($request) {
                                      $q->whereBetween('jamke', [$request->jamke - 1, $request->jamke + 1])
                                        ->orWhere(function($q) use ($request) {
                                            $q->where('jamawal', '<', $request->jamakhir)
                                              ->where('jamakhir', '>', $request->jamawal);
                                        });
                                  })
                                  ->exists();
        
        if ($conflict) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi konflik jadwal dengan jadwal yang sudah ada.');
        }
        
        JadwalPelajaran::create($request->validated());
        
        return redirect()->route('jadwal-pelajaran.index')
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function show(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->load(['tahunAjaran', 'kelas', 'mataPelajaran', 'guru']);
        
        return view('jadwal-pelajaran.show', compact('jadwalPelajaran'));
    }

    public function edit(JadwalPelajaran $jadwalPelajaran)
    {
        $tahunAjaranList = TahunAjaran::orderBy('tahunajaran', 'desc')->get();
        $kelasList = Kelas::orderBy('nama', 'asc')->get();
        $mataPelajaranList = MataPelajaran::with('kategori')->orderBy('nama', 'asc')->get();
        $guruList = User::where('role', 'guru')->orderBy('name', 'asc')->get();
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        
        return view('jadwal-pelajaran.edit', compact('jadwalPelajaran', 'tahunAjaranList', 'kelasList', 'mataPelajaranList', 'guruList', 'hariList'));
    }

    public function update(UpdateJadwalPelajaranRequest $request, JadwalPelajaran $jadwalPelajaran)
    {
        // Cek konflik jadwal (kecuali jadwal yang sedang diedit)
        $conflict = JadwalPelajaran::where('id_tahunajaran', $request->id_tahunajaran)
                                  ->where('id_kelas', $request->id_kelas)
                                  ->where('hari', $request->hari)
                                  ->where('id', '!=', $jadwalPelajaran->id)
                                  ->where(function($q) use ($request) {
                                      $q->whereBetween('jamke', [$request->jamke - 1, $request->jamke + 1])
                                        ->orWhere(function($q) use ($request) {
                                            $q->where('jamawal', '<', $request->jamakhir)
                                              ->where('jamakhir', '>', $request->jamawal);
                                        });
                                  })
                                  ->exists();
        
        if ($conflict) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi konflik jadwal dengan jadwal yang sudah ada.');
        }
        
        $jadwalPelajaran->update($request->validated());
        
        return redirect()->route('jadwal-pelajaran.index')
            ->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->delete();
        
        return redirect()->route('jadwal-pelajaran.index')
            ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }
}