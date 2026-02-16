@extends('layouts.app')

@section('title', 'Detail Jenis Kegiatan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-6">Detail Jenis Kegiatan</h3>

    <p><strong>Nama Jenis Kegiatan:</strong> {{ $jenisKegiatan->jeniskegiatan }}</p>
    <p><strong>Jumlah Kegiatan:</strong> {{ $jenisKegiatan->kalenderAkademik->count() }} kegiatan</p>

    <div class="mt-6 flex space-x-2">
        <a href="{{ route('jenis-kegiatan.index') }}" class="btn-secondary">Kembali</a>
        <a href="{{ route('jenis-kegiatan.edit', $jenisKegiatan->id) }}" class="btn-primary">Edit</a>
        <form action="{{ route('jenis-kegiatan.destroy', $jenisKegiatan->id) }}" method="POST" 
              onsubmit="return confirm('Yakin ingin menghapus?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger">Hapus</button>
        </form>
    </div>
</div>
@endsection
