@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-6">Detail Mata Pelajaran</h3>

    <p><strong>Kode:</strong> {{ $mataPelajaran->kode }}</p>
    <p><strong>Nama:</strong> {{ $mataPelajaran->nama }}</p>
    <p><strong>Kategori:</strong> {{ $mataPelajaran->kategori->kategori }}</p>

    <div class="mt-6 flex space-x-2">
        <a href="{{ route('mata-pelajaran.index') }}" class="btn-secondary">Kembali</a>
        <a href="{{ route('mata-pelajaran.edit', $mataPelajaran->id) }}" class="btn-primary">Edit</a>
        <form action="{{ route('mata-pelajaran.destroy', $mataPelajaran->id) }}" method="POST" 
              onsubmit="return confirm('Yakin ingin menghapus?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger">Hapus</button>
        </form>
    </div>
</div>
@endsection
