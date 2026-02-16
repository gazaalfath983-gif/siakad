<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\KalenderAkademik;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SantriController extends Controller
{
    public function dashboard()
    {
        // Asumsi santri memiliki kelas (dalam implementasi real, ini akan disesuaikan)
        // Untuk demo, kita ambil kelas pertama
        $kelasSantri = \App\Models\Kelas::first();
        
        if (!$kelasSantri) {
            return view('santri.dashboard')->with('error', 'Kelas tidak ditemukan.');
        }
        
        $today = Carbon::today()->format('l');
        $hariIndonesia = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        $todayIndo = $hariIndonesia[$today];
        
        // Jadwal hari ini untuk kelas santri
        $jadwalHariIni = JadwalPelajaran::with(['mataPelajaran', 'guru'])
            ->where('id_kelas', $kelasSantri->id)
            ->where('hari', $todayIndo)
            ->orderBy('jamke')
            ->get();
        
        // Jadwal minggu ini untuk kelas santri
        $jadwalMingguIni = JadwalPelajaran::with(['mataPelajaran', 'guru'])
            ->where('id_kelas', $kelasSantri->id)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat')")
            ->orderBy('jamke')
            ->get();
        
        // Kegiatan terdekat (30 hari ke depan)
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', true)->first();
        
        if ($tahunAjaranAktif) {
            $kegiatanTerdekat = KalenderAkademik::with('jenisKegiatan')
                ->where('id_tahunajaran', $tahunAjaranAktif->id)
                ->where('tanggal_awal', '>=', Carbon::today())
                ->where('tanggal_awal', '<=', Carbon::today()->addDays(30))
                ->orderBy('tanggal_awal')
                ->limit(5)
                ->get();
        } else {
            $kegiatanTerdekat = collect();
        }
        
        return view('santri.dashboard', compact(
            'jadwalHariIni', 'jadwalMingguIni', 'kegiatanTerdekat'
        ));
    }
}