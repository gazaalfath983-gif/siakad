@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h3 class="text-xl font-semibold mb-6">Tambah Mata Pelajaran</h3>

    <form action="{{ route('mata-pelajaran.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="kode" class="form-label">Kode Mata Pelajaran</label>
                <input type="text" name="kode" id="kode"
                    class="form-input @error('kode') border-red-500 @enderror"
                    value="{{ old('kode') }}" placeholder="Contoh: MAT, BIN, BIG" required>
                @error('kode')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="nama" class="form-label">Nama Mata Pelajaran</label>
                <input type="text" name="nama" id="nama"
                    class="form-input @error('nama') border-red-500 @enderror"
                    value="{{ old('nama') }}" placeholder="Contoh: Matematika, Bahasa Indonesia" required>
                @error('nama')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="mb-4">
            <label for="id_kategori" class="form-label">Kategori</label>
            <select name="id_kategori" id="id_kategori"
                class="form-input @error('id_kategori') border-red-500 @enderror" required>
                <option value="">Pilih Kategori</option>
                @foreach($kategoriList as $kategori)
                <option value="{{ $kategori->id }}" {{ old('id_kategori') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->kategori }}
                </option>
                @endforeach
            </select>
            @error('id_kategori')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-end space-x-3">
            <a href="{{ route('mata-pelajaran.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
