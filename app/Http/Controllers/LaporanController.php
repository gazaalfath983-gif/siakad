<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\KalenderAkademik;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', true)->first();
        
        $jadwal = JadwalPelajaran::with(['mataPelajaran', 'kelas', 'guru'])
            ->where('id_tahunajaran', $tahunAjaranAktif->id)
            ->get();
            
        $kalender = KalenderAkademik::with(['tahunAjaran', 'jenisKegiatan'])
            ->where('id_tahunajaran', $tahunAjaranAktif->id)
            ->get();
            
        return view('laporan.index', compact('jadwal', 'kalender', 'tahunAjaranAktif'));
    }

    public function cetak(Request $request)
    {
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', true)->first();
        
        $jadwal = JadwalPelajaran::with(['mataPelajaran', 'kelas', 'guru'])
            ->where('id_tahunajaran', $tahunAjaranAktif->id)
            ->get();
            
        $kalender = KalenderAkademik::with(['tahunAjaran', 'jenisKegiatan'])
            ->where('id_tahunajaran', $tahunAjaranAktif->id)
            ->get();
            
        $pdf = PDF::loadView('laporan.cetak', compact('jadwal', 'kalender', 'tahunAjaranAktif'));
        
        return $pdf->download('laporan-akademik-' . date('Y-m-d') . '.pdf');
    }
}