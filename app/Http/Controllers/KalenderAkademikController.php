<?php

namespace App\Http\Controllers;

use App\Models\KalenderAkademik;
use App\Models\TahunAjaran;
use App\Models\JenisKegiatan;
use App\Http\Requests\StoreKalenderAkademikRequest;
use App\Http\Requests\UpdateKalenderAkademikRequest;
use Illuminate\Http\Request;

class KalenderAkademikController extends Controller
{
    public function index(Request $request)
    {
        $query = KalenderAkademik::with(['tahunAjaran', 'jenisKegiatan']);
        
        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('acara', 'like', "%{$search}%")
                  ->orWhereHas('tahunAjaran', function($q) use ($search) {
                      $q->where('tahunajaran', 'like', "%{$search}%");
                  })
                  ->orWhereHas('jenisKegiatan', function($q) use ($search) {
                      $q->where('jeniskegiatan', 'like', "%{$search}%");
                  });
        }
        
        // Filter tahun ajaran
        if ($request->has('tahun_ajaran') && !empty($request->tahun_ajaran)) {
            $query->where('id_tahunajaran', $request->tahun_ajaran);
        }
        
        // Filter jenis kegiatan
        if ($request->has('jenis_kegiatan') && !empty($request->jenis_kegiatan)) {
            $query->where('id_kegiatan', $request->jenis_kegiatan);
        }
        
        // Filter tanggal
        if ($request->has('tanggal_awal') && !empty($request->tanggal_awal)) {
            $query->where('tanggal_awal', '>=', $request->tanggal_awal);
        }
        
        if ($request->has('tanggal_akhir') && !empty($request->tanggal_akhir)) {
            $query->where('tanggal_akhir', '<=', $request->tanggal_akhir);
        }
        
        $kalenderAkademik = $query->orderBy('tanggal_awal', 'desc')->paginate(10);
        $tahunAjaranList = TahunAjaran::orderBy('tahunajaran', 'desc')->get();
        $jenisKegiatanList = JenisKegiatan::orderBy('jeniskegiatan', 'asc')->get();
        
        return view('kalender-akademik.index', compact('kalenderAkademik', 'tahunAjaranList', 'jenisKegiatanList'));
    }

    public function create()
    {
        $tahunAjaranList = TahunAjaran::orderBy('tahunajaran', 'desc')->get();
        $jenisKegiatanList = JenisKegiatan::orderBy('jeniskegiatan', 'asc')->get();
        // Hanya admin yang boleh tambah data
        if (!auth()->user()->can('isAdmin')) {
            abort(403, 'Hanya admin yang bisa menambah data');
        }
        return view('kalender-akademik.create', compact('tahunAjaranList', 'jenisKegiatanList'));
    }

    public function store(StoreKalenderAkademikRequest $request)
    {
        KalenderAkademik::create($request->validated());
        
        return redirect()->route('kalender-akademik.index')
            ->with('success', 'Kalender akademik berhasil ditambahkan.');
    }

    public function show(KalenderAkademik $kalenderAkademik)
    {
        $kalenderAkademik->load(['tahunAjaran', 'jenisKegiatan']);
        
        return view('kalender-akademik.show', compact('kalenderAkademik'));
    }

    public function edit(KalenderAkademik $kalenderAkademik)
    {
        $tahunAjaranList = TahunAjaran::orderBy('tahunajaran', 'desc')->get();
        $jenisKegiatanList = JenisKegiatan::orderBy('jeniskegiatan', 'asc')->get();
        
        return view('kalender-akademik.edit', compact('kalenderAkademik', 'tahunAjaranList', 'jenisKegiatanList'));
    }

    public function update(UpdateKalenderAkademikRequest $request, KalenderAkademik $kalenderAkademik)
    {
        $kalenderAkademik->update($request->validated());
        
        return redirect()->route('kalender-akademik.index')
            ->with('success', 'Kalender akademik berhasil diperbarui.');
    }

    public function destroy(KalenderAkademik $kalenderAkademik)
    {
        $kalenderAkademik->delete();
        
        return redirect()->route('kalender-akademik.index')
            ->with('success', 'Kalender akademik berhasil dihapus.');
    }
    
}