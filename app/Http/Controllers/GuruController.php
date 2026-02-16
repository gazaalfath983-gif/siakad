<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\KalenderAkademik;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GuruController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();

        // Konversi hari ke Bahasa Indonesia
        $today = Carbon::today()->format('l');
        $hariIndonesia = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];
        $todayIndo = $hariIndonesia[$today] ?? $today;

        // Statistik
        $jadwalCount = JadwalPelajaran::where('id_guru', $userId)->count();
        $mapelCount  = JadwalPelajaran::where('id_guru', $userId)
                        ->distinct('id_mapel')->count('id_mapel');
        $kelasCount  = JadwalPelajaran::where('id_guru', $userId)
                        ->distinct('id_kelas')->count('id_kelas');

        $tahunAjaranAktif = TahunAjaran::where('status', true)->first();
        $eventCount = $tahunAjaranAktif
            ? KalenderAkademik::where('id_tahunajaran', $tahunAjaranAktif->id)->count()
            : 0;

        // Jadwal Hari Ini
        $jadwalHariIni = JadwalPelajaran::with(['mataPelajaran', 'kelas'])
            ->where('id_guru', $userId)
            ->where('hari', $todayIndo)
            ->orderBy('jamke')
            ->get();

        // Jadwal Minggu Ini
        $jadwalMingguIni = JadwalPelajaran::with(['mataPelajaran', 'kelas'])
            ->where('id_guru', $userId)
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('jamke')
            ->get();

        return view('guru.dashboard', compact(
            'jadwalCount',
            'mapelCount',
            'kelasCount',
            'eventCount',
            'jadwalHariIni',
            'jadwalMingguIni'
        ));
    }
}
