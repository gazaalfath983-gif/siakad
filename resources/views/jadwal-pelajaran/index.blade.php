@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-xl font-semibold mb-6">Jadwal Pelajaran</h1>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="mb-4 px-4 py-2 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif

    {{-- Search & Filter --}}
    <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-2">
        <input type="text" name="search" class="border border-gray-300 rounded px-3 py-2 w-full text-sm focus:outline-none focus:border-blue-500" placeholder="Cari jadwal..." value="{{ request('search') }}">

        <select name="tahun_ajaran" class="border border-gray-300 rounded px-3 py-2 w-full text-sm focus:outline-none focus:border-blue-500">
            <option value="">-- Tahun Ajaran --</option>
            @foreach($tahunAjaranList as $ta)
                <option value="{{ $ta->id }}" {{ request('tahun_ajaran') == $ta->id ? 'selected' : '' }}>
                    {{ $ta->tahunajaran }}
                </option>
            @endforeach
        </select>

        <select name="kelas" class="border border-gray-300 rounded px-3 py-2 w-full text-sm focus:outline-none focus:border-blue-500">
            <option value="">-- Kelas --</option>
            @foreach($kelasList as $kelas)
                <option value="{{ $kelas->id }}" {{ request('kelas') == $kelas->id ? 'selected' : '' }}>
                    {{ $kelas->nama }}
                </option>
            @endforeach
        </select>

        <select name="hari" class="border border-gray-300 rounded px-3 py-2 w-full text-sm focus:outline-none focus:border-blue-500">
            <option value="">-- Hari --</option>
            @foreach($hariList as $hari)
                <option value="{{ $hari }}" {{ request('hari') == $hari ? 'selected' : '' }}>
                    {{ $hari }}
                </option>
            @endforeach
        </select>

        <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium transition">Filter</button>
    </form>

    {{-- Tombol Tambah hanya untuk admin --}}
    @can('isAdmin')
        <a href="{{ route('jadwal-pelajaran.create') }}"
           class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded shadow transition mb-6">
            + Tambah Jadwal
        </a>
    @endcan

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">Hari</th>
                    <th class="px-4 py-3 text-left font-semibold">Jam Ke</th>
                    <th class="px-4 py-3 text-left font-semibold">Jam Awal</th>
                    <th class="px-4 py-3 text-left font-semibold">Jam Akhir</th>
                    <th class="px-4 py-3 text-left font-semibold">Kelas</th>
                    <th class="px-4 py-3 text-left font-semibold">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left font-semibold">Guru</th>
                    <th class="px-4 py-3 text-left font-semibold">Tahun Ajaran</th>
                    <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
            @forelse($jadwalPelajaran as $jadwal)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $jadwal->hari }}</td>
                    <td class="px-4 py-3">{{ $jadwal->jamke }}</td>
                    <td class="px-4 py-3">{{ $jadwal->jamawal }}</td>
                    <td class="px-4 py-3">{{ $jadwal->jamakhir }}</td>
                    <td class="px-4 py-3">{{ $jadwal->kelas->nama }}</td>
                    <td class="px-4 py-3">{{ $jadwal->mataPelajaran->namamapel ?? $jadwal->mataPelajaran->nama ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $jadwal->guru?->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $jadwal->tahunAjaran->tahunajaran }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('jadwal-pelajaran.show', $jadwal->id) }}"
                                class="p-2 rounded hover:bg-blue-50 text-blue-600 text-xs" title="Lihat">
                                Lihat
                            </a>
                            @can('isAdmin')
                                <a href="{{ route('jadwal-pelajaran.edit', $jadwal->id) }}"
                                    class="p-2 rounded hover:bg-yellow-50 text-yellow-600 text-xs" title="Edit">
                                    Edit
                                </a>
                                <form action="{{ route('jadwal-pelajaran.destroy', $jadwal->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 rounded hover:bg-red-50 text-red-600 text-xs"
                                        onclick="return confirm('Hapus jadwal ini?')">
                                        Hapus
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="px-4 py-3 text-center">Tidak ada data jadwal pelajaran.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $jadwalPelajaran->links() }}
    </div>
</div>
@endsection