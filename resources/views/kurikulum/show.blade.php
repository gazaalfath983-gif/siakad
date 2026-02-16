@extends('layouts.app')

@section('title', 'Detail Kurikulum')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h3 class="text-xl font-semibold mb-6">Detail Kurikulum</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h4 class="text-sm font-medium text-gray-500">Tahun Ajaran</h4>
            <p class="mt-1 text-lg">{{ $kurikulum->tahunAjaran->tahunajaran }}</p>
        </div>
        
        <div>
            <h4 class="text-sm font-medium text-gray-500">Kelas</h4>
            <p class="mt-1 text-lg">{{ $kur极
            <p class="mt-1 text-lg">{{ $kurikulum->kelas->nama }}</p>
        </div>
        
        <div>
            <h4 class="text-sm font-medium text-gray-500">Mata Pelajaran</h4>
            <p class="mt-1 text-lg">{{ $kurikulum->mataPelajaran->nama }} ({{ $kurikulum->mataPelajaran->kategori->kategori }})</p>
        </div>
        
        <div>
            <h4 class="text-sm font-medium text-gray-500">Total Jam</h4>
            <p class="mt-1 text-lg">{{ $kurikulum->totaljam }} jam</p>
        </div>
        
        <div>
            <h4 class="text-sm font-medium text-gray-500">Dibuat Pada</h4>
            <p class="mt-1">{{ $kurikulum->created_at->format('d M Y H:i') }}</p>
        </div>
        
        <div>
            <h4 class="text-sm font-medium text-gray-500">Diperbarui Pada</h4>
            <p class="mt-1">{{ $kurikulum->updated_at->format('d M Y H:i') }}</极
            <p class="mt-1">{{ $kurikulum->updated_at->format('d M Y H:i') }}</p>
        </div>
    </div>
    
    <div class="mt-8 pt-6 border-t border-gray-200">
        <div class="flex justify-end space-x-3">
            <a href="{{ route('kurikulum.index') }}" class="btn-secondary">
                Kembali
            </a>
            <a href="{{ route('kurikulum.edit', $kurikulum->id) }}" class="btn-primary">
                Edit
            </a>
        </div>
    </div>
</div>
@endsection