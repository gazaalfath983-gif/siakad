<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\JenisKegiatanController;
use App\Http\Controllers\KalenderAkademikController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KategoriPelajaranController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\JadwalPelajaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\DashboardAdminController;
use Illuminate\Support\Facades\Route;

// Halaman welcome
Route::get('/', function () {
    return view('welcome');
});

// Dashboard redirect berdasarkan role
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'guru') {
        return redirect()->route('guru.dashboard');
    } elseif ($user->role === 'santri') {
        return redirect()->route('santri.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard
    Route::get('/admin/dashboard', [DashboardAdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // API routes for dashboard data
    Route::get('/admin/dashboard/chart-data', [DashboardAdminController::class, 'getChartData'])->name('admin.dashboard.chart-data');
    Route::get('/admin/dashboard/system-overview', [DashboardAdminController::class, 'getSystemOverview'])->name('admin.dashboard.system-overview');
    Route::get('/admin/dashboard/quick-stats', [DashboardAdminController::class, 'getQuickStats'])->name('admin.dashboard.quick-stats');
    
    // Resource routes
    Route::resource('tahun-ajaran', TahunAjaranController::class);
    Route::resource('jenis-kegiatan', JenisKegiatanController::class);
    Route::resource('kalender-akademik', KalenderAkademikController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('kategori-pelajaran', KategoriPelajaranController::class);
    Route::resource('mata-pelajaran', MataPelajaranController::class);
    Route::resource('kurikulum', KurikulumController::class);
    Route::resource('jadwal-pelajaran', JadwalPelajaranController::class);
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
});
// ===================== GURU =====================
Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/guru/dashboard', [GuruController::class, 'dashboard'])->name('guru.dashboard');

    Route::resource('mata-pelajaran', MataPelajaranController::class)
        ->only(['index', 'show'])
        ->names([
            'index' => 'mata-pelajaran.index',
            'show' => 'mata-pelajaran.show',
        ]);

    Route::resource('jadwal-pelajaran', JadwalPelajaranController::class)
        ->only(['index', 'show'])
        ->names([
            'index' => 'jadwal-pelajaran.index',
            'show' => 'jadwal-pelajaran.show',
        ]);

    Route::resource('kurikulum', KurikulumController::class)
        ->only(['index', 'show'])
        ->names([
            'index' => 'kurikulum.index',
            'show' => 'kurikulum.show',
        ]);

    Route::resource('kalender-akademik', KalenderAkademikController::class)
        ->only(['index', 'show'])
        ->names([
            'index' => 'kalender-akademik.index',
            'show' => 'kalender-akademik.show',
        ]);
});
Route::middleware('role:guru,santri')->group(function () {
    Route::get('/jadwal-pelajaran', [JadwalPelajaranController::class, 'index'])
        ->name('jadwal-pelajaran.index');
});
// ===================== SANTRI =====================
Route::middleware(['auth', 'role:santri,guru'])->group(function () {
    Route::get('/santri/dashboard', [SantriController::class, 'dashboard'])->name('santri.dashboard');

    Route::resource('jadwal-pelajaran', JadwalPelajaranController::class)
        ->only(['index', 'show'])
        ->names([
            'index' => 'jadwal-pelajaran.index',
            'show' => 'jadwal-pelajaran.show',
        ]);

    Route::resource('kalender-akademik', KalenderAkademikController::class)
        ->only(['index', 'show'])
        ->names([
            'index' => 'kalender-akademik.index',
            'show' => 'kalender-akademik.show',
        ]);
});

// ===================== PROFILE =====================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
