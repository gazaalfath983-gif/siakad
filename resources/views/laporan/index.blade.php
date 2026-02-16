@extends('layouts.app')

@section('title', 'Laporan Akademik')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-xl font-semibold mb-2">Laporan Akademik</h1>
    <p class="mb-4"><b>Tahun Ajaran Aktif:</b> {{ $tahunAjaranAktif->tahunajaran }}</p>

    <a href="{{ route('laporan.cetak') }}" target="_blank"
       class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded shadow transition mb-6">
        📄 Cetak PDF
    </a>

    <h2 class="text-lg font-semibold mb-2 mt-6">📘 Jadwal Pelajaran</h2>
    <div class="overflow-x-auto mb-6">
        <table class="min-w-full bg-white rounded-lg overflow-hidden text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">Hari</th>
                    <th class="px-4 py-3 text-left font-semibold">Jam Ke</th>
                    <th class="px-4 py-3 text-left font-semibold">Jam</th>
                    <th class="px-4 py-3 text-left font-semibold">Kelas</th>
                    <th class="px-4 py-3 text-left font-semibold">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left font-semibold">Guru</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                @forelse($jadwal as $j)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $j->hari }}</td>
                    <td class="px-4 py-3">{{ $j->jamke }}</td>
                    <td class="px-4 py-3">{{ $j->jamawal }} - {{ $j->jamakhir }}</td>
                    <td class="px-4 py-3">{{ $j->kelas->nama }}</td>
                    <td class="px-4 py-3">{{ $j->mataPelajaran->nama }}</td>
                    <td class="px-4 py-3">{{ $j->guru?->name ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-3 text-center">Tidak ada data jadwal pelajaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="text-lg font-semibold mb-2">📅 Kalender Akademik</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal Awal</th>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal Akhir</th>
                    <th class="px-4 py-3 text-left font-semibold">Kegiatan</th>
                    <th class="px-4 py-3 text-left font-semibold">Acara</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                @forelse($kalender as $k)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $k->tanggal_awal->format('d-m-Y') }}</td>
                    <td class="px-4 py-3">{{ $k->tanggal_akhir->format('d-m-Y') }}</td>
                    <td class="px-4 py-3">{{ $k->jenisKegiatan->jeniskegiatan ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $k->acara ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-3 text-center">Tidak ada data kalender akademik.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection