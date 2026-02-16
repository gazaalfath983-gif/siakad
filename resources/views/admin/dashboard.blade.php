@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Header Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <!-- Tahun Ajaran -->
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-6 shadow-sm border border-blue-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-blue-800">{{ $stats['tahun_ajaran'] ?? 0 }}</h4>
                    <p class="text-blue-600">Tahun Ajaran</p>
                </div>
            </div>
        </div>

        <!-- Kelas -->
        <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-6 shadow-sm border border-green-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-green-800">{{ $stats['kelas'] ?? 0 }}</h4>
                    <p class="text-green-600">Kelas</p>
                </div>
            </div>
        </div>

        <!-- Mata Pelajaran -->
        <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-6 shadow-sm border border-purple-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-purple-800">{{ $stats['mata_pelajaran'] ?? 0 }}</h4>
                    <p class="text-purple-600">Mata Pelajaran</p>
                </div>
            </div>
        </div>

        <!-- Guru -->
        <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-6 shadow-sm border border-orange-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-orange-800">{{ $stats['guru'] ?? 0 }}</h4>
                    <p class="text-orange-600">Guru</p>
                </div>
            </div>
        </div>

        <!-- Santri -->
        <div class="bg-gradient-to-r from-pink-50 to-pink-100 rounded-xl p-6 shadow-sm border border-pink-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-pink-100 text-pink-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-pink-800">{{ $stats['santri'] ?? 0 }}</h4>
                    <p class="text-pink-600">Santri</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Tahun Ajaran Aktif -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Tahun Ajaran Aktif</h3>
                @if(isset($tahunAjaranAktif) && $tahunAjaranAktif)
                <div class="bg-blue-50 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-xl font-bold text-blue-800">{{ $tahunAjaranAktif->tahunajaran }}</h4>
                            <p class="text-blue-600">Status: 
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aktif</span>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-blue-600">
                                {{ $tahunAjaranAktif->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
                @else
                <div class="bg-yellow-50 rounded-lg p-4 text-center">
                    <p class="text-yellow-700">Tidak ada tahun ajaran yang aktif</p>
                    <a href="{{ route('tahun-ajaran.create') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        + Tambah Tahun Ajaran
                    </a>
                </div>
                @endif
            </div>

            <!-- Distribusi Mata Pelajaran -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Mata Pelajaran</h3>
                <div class="space-y-3">
                    @if(isset($distribusiMapel) && $distribusiMapel->count() > 0)
                        @foreach($distribusiMapel as $kategori)
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-medium text-gray-700">{{ $kategori->kategori }}</span>
                                <span class="text-sm text-gray-500">{{ $kategori->mata_pelajaran_count }} mapel</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" 
                                     style="width: {{ ($kategori->mata_pelajaran_count / max($distribusiMapel->max('mata_pelajaran_count'), 1)) * 100 }}%">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-gray-600 text-center py-4">Tidak ada data kategori pelajaran</p>
                    @endif
                </div>
            </div>

            <!-- Aktivitas Terbaru -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                
                <div class="space-y-4">
                    <!-- Tahun Ajaran Terbaru -->
                    <div>
                        <h4 class="font-medium text-gray-700 mb-2">Tahun Ajaran Terbaru</h4>
                        <div class="space-y-2">
                            @if(isset($aktivitasTerbaru['tahun_ajaran']) && $aktivitasTerbaru['tahun_ajaran']->count() > 0)
                                @foreach($aktivitasTerbaru['tahun_ajaran'] as $tahun)
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                    <span class="text-sm">{{ $tahun->tahunajaran }}</span>
                                    <span class="text-xs text-gray-500">{{ $tahun->created_at->diffForHumans() }}</span>
                                </div>
                                @endforeach
                            @else
                                <p class="text-gray-600 text-center py-2">Tidak ada tahun ajaran</p>
                            @endif
                        </div>
                    </div>

                    <!-- Kelas Terbaru -->
                    <div>
                        <h4 class="font-medium text-gray-700 mb-2">Kelas Terbaru</h4>
                        <div class="space-y-2">
                            @if(isset($aktivitasTerbaru['kelas']) && $aktivitasTerbaru['kelas']->count() > 0)
                                @foreach($aktivitasTerbaru['kelas'] as $kelas)
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                    <span class="text-sm">{{ $kelas->nama }}</span>
                                    <span class="text-xs text-gray-500">{{ $kelas->created_at->diffForHumans() }}</span>
                                </div>
                                @endforeach
                            @else
                                <p class="text-gray-600 text-center py-2">Tidak ada kelas</p>
                            @endif
                        </div>
                    </div>

                    <!-- Mata Pelajaran Terbaru -->
                    <div>
                        <h4 class="font-medium text-gray-700 mb-2">Mata Pelajaran Terbaru</h4>
                        <div class="space-y-2">
                            @if(isset($aktivitasTerbaru['mata_pelajaran']) && $aktivitasTerbaru['mata_pelajaran']->count() > 0)
                                @foreach($aktivitasTerbaru['mata_pelajaran'] as $mapel)
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                    <div>
                                        <span class="text-sm">{{ $mapel->nama }}</span>
                                        <span class="text-xs text-gray-500 ml-2">({{ $mapel->kategori->kategori ?? 'N/A' }})</span>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $mapel->created_at->diffForHumans() }}</span>
                                </div>
                                @endforeach
                            @else
                                <p class="text-gray-600 text-center py-2">Tidak ada mata pelajaran</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <!-- Kegiatan Terdekat -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Kegiatan Terdekat</h3>
                
                @if(isset($kegiatanTerdekat) && $kegiatanTerdekat->count() > 0)
                <div class="space-y-3">
                    @foreach($kegiatanTerdekat as $kegiatan)
                    <div class="border-l-4 border-green-500 pl-4 py-2">
                        <h4 class="font-semibold text-gray-800">{{ $kegiatan->acara }}</h4>
                        <p class="text-sm text-gray-600">{{ $kegiatan->jenisKegiatan->jeniskegiatan ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($kegiatan->tanggal_awal)->format('d M Y') }}
                            @if($kegiatan->tanggal_awal != $kegiatan->tanggal_akhir)
                            - {{ \Carbon\Carbon::parse($kegiatan->tanggal_akhir)->format('d M Y') }}
                            @endif
                        </p>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-600 text-center py-4">Tidak ada kegiatan terdekat</p>
                @endif
                
                <div class="mt-4 text-center">
                    <a href="{{ route('kalender-akademik.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        Lihat semua kegiatan →
                    </a>
                </div>
            </div>

            <!-- Jadwal Hari Ini -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Jadwal Hari Ini</h3>
                
                @if(isset($jadwalHariIni) && $jadwalHariIni->count() > 0)
                <div class="space-y-3">
                    @foreach($jadwalHariIni as $jadwal)
                    <div class="bg-gray-50 rounded-lg p-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-semibold text-gray-800">{{ $jadwal->mataPelajaran->nama ?? 'N/A' }}</h4>
                                <p class="text-sm text-gray-600">{{ $jadwal->kelas->nama ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $jadwal->guru->name ?? 'N/A' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-700">
                                    {{ \Carbon\Carbon::parse($jadwal->jamawal)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($jadwal->jamakhir)->format('H:i') }}
                                </p>
                                <p class="text-xs text-gray-500">Jam ke-{{ $jadwal->jamke }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-600 text-center py-4">Tidak ada jadwal hari ini</p>
                @endif
                
                <div class="mt-4 text-center">
                    <a href="{{ route('jadwal-pelajaran.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        Lihat semua jadwal →
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
                
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('tahun-ajaran.create') }}" class="bg-blue-50 hover:bg-blue-100 text-blue-700 p-3 rounded-lg text-center transition-colors">
                        <svg class="w-6 h-6 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span class="text-sm">Tahun Ajaran</span>
                    </a>
                    
                    <a href="{{ route('kelas.create') }}" class="bg-green-50 hover:bg-green-100 text-green-700 p-3 rounded-lg text-center transition-colors">
                        <svg class="w-6 h-6 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span class="text-sm">Kelas</span>
                    </a>
                    
                    <a href="{{ route('mata-pelajaran.create') }}" class="bg-purple-50 hover:bg-purple-100 text-purple-700 p-3 rounded-lg text-center transition-colors">
                        <svg class="w-6 h-6 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span class="text-sm">Mata Pelajaran</span>
                    </a>
                    
                    <a href="{{ route('jadwal-pelajaran.create') }}" class="bg-orange-50 hover:bg-orange-100 text-orange-700 p-3 rounded-lg text-center transition-colors">
                        <svg class="w-6 h-6 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span class="text-sm">Jadwal</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width Stats -->
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistik Lengkap</h3>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-gray-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">{{ $stats['kalender_akademik'] ?? 0 }}</div>
                <div class="text-sm text-gray-600">Kalender Akademik</div>
            </div>
            
            <div class="text-center p-4 bg-gray-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">{{ $stats['jenis_kegiatan'] ?? 0 }}</div>
                <div class="text-sm text-gray-600">Jenis Kegiatan</div>
            </div>
            
            <div class="text-center p-4 bg-gray-50 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">{{ $stats['kategori_pelajaran'] ?? 0 }}</div>
                <div class="text-sm text-gray-600">Kategori Pelajaran</div>
            </div>
            
            <div class="text-center p-4 bg-gray-50 rounded-lg">
                <div class="text-2xl font-bold text-orange-600">{{ $stats['kurikulum'] ?? 0 }}</div>
                <div class="text-sm text-gray-600">Kurikulum</div>
            </div>
        </div>
    </div>
</div>
@endsection