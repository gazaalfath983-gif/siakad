@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-6">Edit Mata Pelajaran</h3>

    @if ($errors->any())
        <div class="mb-4 text-red-600">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mata-pelajaran.update', $mataPelajaran->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="form-label">Kode</label>
            <input type="text" name="kode" value="{{ old('kode', $mataPelajaran->kode) }}" class="form-input w-full">
        </div>
        <div>
            <label class="form-label">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $mataPelajaran->nama) }}" class="form-input w-full">
        </div>
        <div>
            <label class="form-label">Kategori</label>
            <select name="id_kategori" class="form-input w-full">
                @foreach($kategoriList as $kategori)
                <option value="{{ $kategori->id }}" {{ (old('id_kategori', $mataPelajaran->id_kategori) == $kategori->id) ? 'selected' : '' }}>
                    {{ $kategori->kategori }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="flex space-x-2">
            <button type="submit" class="btn-primary">Update</button>
            <a href="{{ route('mata-pelajaran.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
