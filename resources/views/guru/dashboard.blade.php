@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Statistik Card -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                📘
            </div>
            <div class="ml-4">
                <h4 class="text-2xl font-bold">{{ $jadwalCount ?? 0 }}</h4>
                <p class="text-gray-600">Jadwal Mengajar</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                📚
            </div>
            <div class="ml-4">
                <h4 class="text-2xl font-bold">{{ $mapelCount ?? 0 }}</h4>
                <p class="text-gray-600">Mata Pelajaran</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                🏫
            </div>
            <div class="ml-4">
                <h4 class="text-2xl font-bold">{{ $kelasCount ?? 0 }}</h4>
                <p class="text-gray-600">Kelas Diajar</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                📅
            </div>
            <div class="ml-4">
                <h4 class="text-2xl font-bold">{{ $eventCount ?? 0 }}</h4>
                <p class="text-gray-600">Kegiatan</p>
            </div>
        </div>
    </div>
</div>

<!-- Jadwal Hari Ini -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h3 class="text-xl font-semibold mb-4">Jadwal Mengajar Hari Ini</h3>
    
    @if(isset($jadwalHariIni) && $jadwalHariIni->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left">Jam</th>
                    <th class="px-4 py-3 text-left">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left">Kelas</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                @foreach($jadwalHariIni as $jadwal)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">
                        {{ \Carbon\Carbon::parse($jadwal->jamawal)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($jadwal->jamakhir)->format('H:i') }}
                    </td>
                    <td class="px-4 py-3">{{ $jadwal->mataPelajaran->nama }}</td>
                    <td class="px-4 py-3">{{ $jadwal->kelas->nama }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-gray-600 text-center py-4">Tidak ada jadwal mengajar hari ini.</p>
    @endif
</div>

<!-- Jadwal Minggu Ini -->
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-4">Jadwal Minggu Ini</h3>
    
    @if(isset($jadwalMingguIni) && $jadwalMingguIni->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left">Hari</th>
                    <th class="px-4 py-3 text-left">Jam</th>
                    <th class="px-4 py-3 text-left">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left">Kelas</th>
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
                    <td class="px-4 py-3">{{ $jadwal->kelas->nama }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-gray-600 text-center py-4">Tidak ada jadwal minggu ini.</p>
    @endif
</div>
@endsection
