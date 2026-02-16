@extends('layouts.app')

@section('title', 'Detail Kategori Pelajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-6">Detail Kategori Pelajaran</h3>

    <div class="mb-4">
        <p><strong>Kategori:</strong> {{ $kategoriPelajaran->kategori }}</p>
        <p><strong>Jumlah Mata Pelajaran:</strong> {{ $kategoriPelajaran->mata_pelajaran_count ?? $kategoriPelajaran->mataPelajaran->count() }}</p>
    </div>

    <div class="flex space-x-2">
        <a href="{{ route('kategori-pelajaran.edit', $kategoriPelajaran->id) }}" class="btn-primary">Edit</a>
        <a href="{{ route('kategori-pelajaran.index') }}" class="btn-secondary">Kembali</a>
    </div>
</div>
@endsection
