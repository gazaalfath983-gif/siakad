@extends('layouts.app')

@section('title', 'Daftar Kelas')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <h1 class="text-xl font-semibold">Daftar Kelas</h1>
        <a href="{{ route('kelas.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded shadow transition">
            + Tambah Kelas
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 px-4 py-2 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif

    <div class="mb-6">
        <form method="GET" action="{{ route('kelas.index') }}" class="flex flex-col md:flex-row gap-2 md:gap-4">
            <input type="text" name="search" placeholder="Cari kelas..."
                value="{{ request('search') }}"
                class="border border-gray-300 rounded px-3 py-2 w-full md:w-64 focus:outline-none focus:border-blue-500 text-sm">
            <button type="submit"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium transition">Cari</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">Nama Kelas</th>
                    <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                @forelse($kelas as $k)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $k->nama }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('kelas.show', $k->id) }}"
                                class="p-2 rounded hover:bg-blue-50 text-blue-600 text-xs" title="Lihat Detail">
                                Lihat
                            </a>
                            <a href="{{ route('kelas.edit', $k->id) }}"
                                class="p-2 rounded hover:bg-green-50 text-green-600 text-xs" title="Edit">
                                Edit
                            </a>
                            <form action="{{ route('kelas.destroy', $k->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2 rounded hover:bg-red-50 text-red-600 text-xs"
                                    onclick="return confirm('Yakin ingin menghapus?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="px-4 py-3 text-center">Tidak ada data kelas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $kelas->links() }}
    </div>
</div>
@endsection