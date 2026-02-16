<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use App\Models\KalenderAkademik;
use App\Models\JenisKegiatan;
use App\Models\Kelas;
use App\Models\KategoriPelajaran;
use App\Models\MataPelajaran;
use App\Models\Kurikulum;
use App\Models\JadwalPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    public function dashboard()
    {
        try {
            // Statistik utama
            $stats = [
                'tahun_ajaran' => TahunAjaran::count(),
                'kalender_akademik' => KalenderAkademik::count(),
                'jenis_kegiatan' => JenisKegiatan::count(),
                'kelas' => Kelas::count(),
                'kategori_pelajaran' => KategoriPelajaran::count(),
                'mata_pelajaran' => MataPelajaran::count(),
                'kurikulum' => Kurikulum::count(),
                'jadwal_pelajaran' => JadwalPelajaran::count(),
                'guru' => User::where('role', 'guru')->count(),
                'santri' => User::where('role', 'santri')->count(),
            ];

            // Tahun ajaran aktif
            $tahunAjaranAktif = TahunAjaran::where('status', true)->first();

            // Kegiatan terdekat (30 hari ke depan)
            $kegiatanTerdekat = collect();
            if ($tahunAjaranAktif) {
                $kegiatanTerdekat = KalenderAkademik::with('jenisKegiatan')
                    ->where('id_tahunajaran', $tahunAjaranAktif->id)
                    ->where('tanggal_awal', '>=', Carbon::today())
                    ->where('tanggal_awal', '<=', Carbon::today()->addDays(30))
                    ->orderBy('tanggal_awal')
                    ->limit(5)
                    ->get();
            }

            // Distribusi mata pelajaran per kategori
            $distribusiMapel = KategoriPelajaran::withCount('mataPelajaran')
                ->orderBy('mata_pelajaran_count', 'desc')
                ->get();

            // Jadwal hari ini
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
            $todayIndo = $hariIndonesia[$today] ?? 'Senin';

            $jadwalHariIni = JadwalPelajaran::with(['mataPelajaran', 'kelas', 'guru'])
                ->where('hari', $todayIndo)
                ->orderBy('jamke')
                ->limit(10)
                ->get();

            // Aktivitas terbaru
            $aktivitasTerbaru = [
                'tahun_ajaran' => TahunAjaran::latest()->limit(3)->get(),
                'kelas' => Kelas::latest()->limit(3)->get(),
                'mata_pelajaran' => MataPelajaran::with('kategori')->latest()->limit(3)->get(),
            ];

            // Chart data - Distribusi guru vs santri
            $userDistribution = [
                'labels' => ['Guru', 'Santri'],
                'data' => [
                    User::where('role', 'guru')->count(),
                    User::where('role', 'santri')->count()
                ]
            ];

            // Chart data - Distribusi mata pelajaran per kategori
            $mapelDistribution = [
                'labels' => $distribusiMapel->pluck('kategori'),
                'data' => $distribusiMapel->pluck('mata_pelajaran_count')
            ];

            // Recent activities from all modules
            $recentActivities = $this->getRecentActivities();

            return view('admin.dashboard', compact(
                'stats', 
                'tahunAjaranAktif',
                'kegiatanTerdekat',
                'distribusiMapel',
                'jadwalHariIni',
                'aktivitasTerbaru',
                'userDistribution',
                'mapelDistribution',
                'recentActivities'
            ));

        } catch (\Exception $e) {
            // Fallback if there's any error
            $stats = [
                'tahun_ajaran' => 0,
                'kalender_akademik' => 0,
                'jenis_kegiatan' => 0,
                'kelas' => 0,
                'kategori_pelajaran' => 0,
                'mata_pelajaran' => 0,
                'kurikulum' => 0,
                'jadwal_pelajaran' => 0,
                'guru' => 0,
                'santri' => 0,
            ];

            return view('admin.dashboard', compact('stats'));
        }
    }

    /**
     * Get recent activities from all modules
     */
    private function getRecentActivities()
    {
        $activities = collect();

        // Get recent tahun ajaran
        $tahunAjaran = TahunAjaran::latest()->limit(2)->get();
        foreach ($tahunAjaran as $item) {
            $activities->push([
                'type' => 'tahun_ajaran',
                'icon' => '📅',
                'title' => 'Tahun Ajaran: ' . $item->tahunajaran,
                'description' => 'Status: ' . ($item->status ? 'Aktif' : 'Tidak Aktif'),
                'time' => $item->created_at->diffForHumans(),
                'color' => 'blue'
            ]);
        }

        // Get recent kelas
        $kelas = Kelas::latest()->limit(2)->get();
        foreach ($kelas as $item) {
            $activities->push([
                'type' => 'kelas',
                'icon' => '🏫',
                'title' => 'Kelas: ' . $item->nama,
                'description' => 'Kelas baru ditambahkan',
                'time' => $item->created_at->diffForHumans(),
                'color' => 'green'
            ]);
        }

        // Get recent mata pelajaran
        $mataPelajaran = MataPelajaran::with('kategori')->latest()->limit(2)->get();
        foreach ($mataPelajaran as $item) {
            $activities->push([
                'type' => 'mata_pelajaran',
                'icon' => '📚',
                'title' => 'Mata Pelajaran: ' . $item->nama,
                'description' => 'Kategori: ' . $item->kategori->kategori,
                'time' => $item->created_at->diffForHumans(),
                'color' => 'purple'
            ]);
        }

        // Get recent jadwal
        $jadwal = JadwalPelajaran::with(['mataPelajaran', 'kelas'])->latest()->limit(2)->get();
        foreach ($jadwal as $item) {
            $activities->push([
                'type' => 'jadwal',
                'icon' => '⏰',
                'title' => 'Jadwal: ' . $item->mataPelajaran->nama,
                'description' => 'Kelas: ' . $item->kelas->nama . ', Hari: ' . $item->hari,
                'time' => $item->created_at->diffForHumans(),
                'color' => 'orange'
            ]);
        }

        // Sort by creation time and take latest 6
        return $activities->sortByDesc('time')->take(6);
    }

    /**
     * Get statistics data for charts
     */
    public function getChartData()
    {
        try {
            // Data for user distribution chart
            $userData = [
                'guru' => User::where('role', 'guru')->count(),
                'santri' => User::where('role', 'santri')->count()
            ];

            // Data for mata pelajaran distribution
            $mapelData = KategoriPelajaran::withCount('mataPelajaran')
                ->orderBy('mata_pelajaran_count', 'desc')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->kategori => $item->mata_pelajaran_count];
                });

            // Data for monthly activities
            $monthlyActivities = KalenderAkademik::select(
                DB::raw('MONTH(tanggal_awal) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('tanggal_awal', date('Y'))
            ->groupBy('month')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->month => $item->count];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'users' => $userData,
                    'mapel' => $mapelData,
                    'monthly_activities' => $monthlyActivities
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch chart data'
            ], 500);
        }
    }

    /**
     * Get system overview statistics
     */
    public function getSystemOverview()
    {
        try {
            $overview = [
                'total_modules' => 9, // Total number of modules in the system
                'active_users' => User::where('active', true)->count(),
                'upcoming_events' => KalenderAkademik::where('tanggal_awal', '>=', Carbon::today())
                    ->where('tanggal_awal', '<=', Carbon::today()->addDays(7))
                    ->count(),
                'recent_activities' => $this->getRecentActivitiesCount()
            ];

            return response()->json([
                'success' => true,
                'data' => $overview
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch system overview'
            ], 500);
        }
    }

    /**
     * Get count of recent activities in last 7 days
     */
    private function getRecentActivitiesCount()
    {
        $sevenDaysAgo = Carbon::now()->subDays(7);

        $counts = [
            'tahun_ajaran' => TahunAjaran::where('created_at', '>=', $sevenDaysAgo)->count(),
            'kelas' => Kelas::where('created_at', '>=', $sevenDaysAgo)->count(),
            'mata_pelajaran' => MataPelajaran::where('created_at', '>=', $sevenDaysAgo)->count(),
            'jadwal' => JadwalPelajaran::where('created_at', '>=', $sevenDaysAgo)->count(),
            'kegiatan' => KalenderAkademik::where('created_at', '>=', $sevenDaysAgo)->count()
        ];

        return array_sum($counts);
    }

    /**
     * Get quick stats for dashboard cards
     */
    public function getQuickStats()
    {
        try {
            $stats = [
                [
                    'title' => 'Total Guru',
                    'value' => User::where('role', 'guru')->count(),
                    'icon' => '👨‍🏫',
                    'color' => 'blue',
                    'change' => '+5%' // Example change percentage
                ],
                [
                    'title' => 'Total Santri',
                    'value' => User::where('role', 'santri')->count(),
                    'icon' => '👨‍🎓',
                    'color' => 'green',
                    'change' => '+12%'
                ],
                [
                    'title' => 'Mata Pelajaran',
                    'value' => MataPelajaran::count(),
                    'icon' => '📚',
                    'color' => 'purple',
                    'change' => '+3%'
                ],
                [
                    'title' => 'Kegiatan Mendatang',
                    'value' => KalenderAkademik::where('tanggal_awal', '>=', Carbon::today())->count(),
                    'icon' => '📅',
                    'color' => 'orange',
                    'change' => '+8%'
                ]
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch quick stats'
            ], 500);
        }
    }
}