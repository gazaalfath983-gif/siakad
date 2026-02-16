@extends('layouts.app')

@section('title', 'Dashboard Santri')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <!-- Jadwal Hari Ini -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-semibold mb-4">Jadwal Pelajaran Hari Ini</h3>
        
        @if($jadwalHariIni->count() > 0)
        <div class="space-y-3">
            @foreach($jadwalHariIni as $jadwal)
            <div class="border-l-4 border-blue-500 pl-4 py-2">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="font-semibold">{{ $jadwal->mataPelajaran->nama }}</h4>
                        <p class="text-sm text-gray-600">{{ $jadwal->guru->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium">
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
        <p class="text-gray-600 text-center py-4">Tidak ada jadwal pelajaran hari ini.</p>
        @endif
    </div>

    <!-- Kalender Akademik -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-semibold mb-4">Kegiatan Terdekat</h3>
        
        @if($kegiatanTerdekat->count() > 0)
        <div class="space-y-3">
            @foreach($kegiatanTerdekat as $kegiatan)
            <div class="border-l-4 border-green-500 pl-4 py-2">
                <h4 class="font-semibold">{{ $kegiatan->acara }}</h4>
                <p class="text-sm text-gray-600">{{ $kegiatan->jenisKegiatan->jeniskegiatan }}</p>
                <p class="text-sm text-gray-500">
                    {{ \Carbon\Carbon::parse($kegiatan->tanggal_awal)->format('d M Y') }}
                    @if($kegiatan->tanggal_awal != $kegiatan->tanggal_akhir)
                    - {{ \Carbon\Carbon::parse($kegiatan->tanggal_akhir)->format('d M Y') }}
                    @endif
                </p>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-600 text-center py-4">Tidak ada kegiatan terdekat.</p>
        @endif
    </div>
</div>

<!-- Jadwal Minggu Ini -->
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-4">Jadwal Pelajaran Minggu Ini</h3>
    
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left">Hari</th>
                    <th class="px-4 py-3 text-left">Jam</th>
                    <th class="px-4 py-3 text-left">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left">Guru</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                @foreach($jadwalMingguIni as $jadwal)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $jadwal->hari }}</td>
                    <td class="px-4 py-3">
                        {{ \Carbon\Carbon::parse($jadwal->jamawal)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($jadwal->jamakhir)->format('H:i') }}
                    </td>
                    <td class="px-4 py-3">{{ $jadwal->mataPelajaran->nama }}</td>
                    <td class="px-4 py-3">{{ $jadwal->guru->name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection