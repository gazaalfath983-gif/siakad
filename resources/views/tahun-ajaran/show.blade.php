@extends('layouts.app')

@section('title', 'Detail Tahun Ajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h3 class="text-xl font-semibold mb-6">Detail Tahun Ajaran</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h4 class="text-sm font-medium text-gray-500">Tahun Ajaran</h4>
            <p class="mt-1 text-lg">{{ $tahunAjaran->tahunajaran }}</p>
        </div>

        <div>
            <h4 class="text-sm font-medium text-gray-500">Status</h4>
            <p class="mt-1">
                <span class="px-3 py-1 text-sm rounded-full {{ $tahunAjaran->status ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $tahunAjaran->status ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </p>
        </div>

        <div>
            <h4 class="text-sm font-medium text-gray-500">Dibuat Pada</h4>
            <p class="mt-1">{{ $tahunAjaran->created_at->format('d M Y H:i') }}</p>
        </div>

        <div>
            <h4 class="text-sm font-medium text-gray-500">Diperbarui Pada</h4>
            <p class="mt-1">{{ $tahunAjaran->updated_at->format('d M Y H:i') }}</p>
        </div>
    </div>

    <div class="mt-8 pt-6 border-t border-gray-200">
        <div class="flex justify-end space-x-3">
            <a href="{{ route('tahun-ajaran.index') }}" class="btn-secondary">
                Kembali
            </a>
            <a href="{{ route('tahun-ajaran.edit', $tahunAjaran->id) }}" class="btn-primary">
                Edit
            </a>
        </div>
    </div>
</div>
@endsection
