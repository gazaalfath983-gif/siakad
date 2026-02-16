@extends('layouts.app')

@section('title', 'Kurikulum')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-semibold">Daftar Kurikulum</h3>
        <a href="{{ route('kurikulum.create') }}" class="btn-primary">
            Tambah Kurikulum
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="mb-6 card">
        <form action="{{ route('kurikulum.index') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Cari Tahun/Kelas/Mapel</label>
                    <input type="text" name="search" placeholder="Cari..." value="{{ request('search') }}"
                        class="form-input">
                </div>

                <div>
                    <label class="form-label">Tahun Ajaran</label>
                    <select name="tahun_ajaran" class="form-input">
                        <option value="">Semua Tahun Ajaran</option>
                        @foreach($tahunAjaranList as $tahun)
                        <option value="{{ $tahun->id }}" {{ request('tahun_ajaran') == $tahun->id ? 'selected' : '' }}>
                            {{ $tahun->tahunajaran }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-input">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('kelas') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 flex items-end">
                <button type="submit" class="btn-primary mr-2">Terapkan</button>
                @if(request()->hasAny(['search', 'tahun_ajaran', 'kelas']))
                <a href="{{ route('kurikulum.index') }}" class="btn-secondary">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">Tahun Ajaran</th>
                    <th class="px-4 py-3 text-left">Kelas</th>
                    <th class="px-4 py-3 text-left">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left">Total Jam</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                @forelse($kurikulum as $item)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">
                        {{ $loop->iteration + ($kurikulum->currentPage() - 1) * $kurikulum->perPage() }}
                    </td>
                    <td class="px-4 py-3">{{ $item->tahunAjaran->tahunajaran }}</td>
                    <td class="px-4 py-3">{{ $item->kelas->nama }}</td>
                    <td class="px-4 py-3">{{ $item->mataPelajaran->nama }}</td>
                    <td class="px-4 py-3">{{ $item->totaljam }} jam</td>
                    <td class="px-4 py-3">
                        <div class="flex space-x-2">
                            <!-- Show -->
                            <a href="{{ route('kurikulum.show', $item->id) }}" class="text-blue-500 hover:text-blue-700">
                                👁️
                            </a>
                            <!-- Edit -->
                            <a href="{{ route('kurikulum.edit', $item->id) }}" class="text-green-500 hover:text-green-700">
                                ✏️
                            </a>
                            <!-- Delete -->
                            <form action="{{ route('kurikulum.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete(event, 'delete-form-{{ $item->id }}')"
                                    class="text-red-500 hover:text-red-700">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-3 text-center">Tidak ada data kurikulum.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $kurikulum->withQueryString()->links() }}
    </div>
</div>
@endsection
 