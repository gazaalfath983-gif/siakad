@extends('layouts.app')

@section('title', 'Tambah Kalender Akademik')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-3xl mx-auto">
    <h3 class="text-xl font-semibold mb-6">Tambah Kalender Akademik</h3>

    <form action="{{ route('kalender-akademik.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="id_tahunajaran" class="form-label">Tahun Ajaran</label>
                <select name="id_tahunajaran" id="id_tahunajaran" class="form-input" required>
                    <option value="">Pilih Tahun Ajaran</option>
                    @foreach($tahunAjaranList as $tahun)
                    <option value="{{ $tahun->id }}" {{ old('id_tahunajaran') == $tahun->id ? 'selected' : '' }}>
                        {{ $tahun->tahunajaran }}
                    </option>
                    @endforeach
                </select>
                @error('id_tahunajaran')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="id_kegiatan" class="form-label">Jenis Kegiatan</label>
                <select name="id_kegiatan" id="id_kegiatan" class="form-input" required>
                    <option value="">Pilih Jenis Kegiatan</option>
                    @foreach($jenisKegiatanList as $jenis)
                    <option value="{{ $jenis->id }}" {{ old('id_kegiatan') == $jenis->id ? 'selected' : '' }}>
                        {{ $jenis->jeniskegiatan }}
                    </option>
                    @endforeach
                </select>
                @error('id_kegiatan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" 
                    class="form-input @error('tanggal_awal') border-red-500 @enderror" 
                    value="{{ old('tanggal_awal') }}" required>
                @error('tanggal_awal')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" 
                    class="form-input @error('tanggal_akhir') border-red-500 @enderror" 
                    value="{{ old('tanggal_akhir') }}" required>
                @error('tanggal_akhir')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="mb-4">
            <label for="acara" class="form-label">Acara/Kegiatan</label>
            <input type="text" name="acara" id="acara" 
                class="form-input @error('acara') border-red-500 @enderror" 
                value="{{ old('acara') }}" placeholder="Nama acara atau kegiatan" required>
            @error('acara')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-end space-x-3">
            <a href="{{ route('kalender-akademik.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection