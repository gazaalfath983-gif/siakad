@extends('layouts.app')

@section('title', 'Tambah Jadwal Pelajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-3xl mx-auto">
    <h3 class="text-xl font-semibold mb-6">Tambah Jadwal Pelajaran</h3>

    <form action="{{ route('jadwal-pelajaran.store') }}" method="POST">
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
                <label for="id_kelas" class="form-label">Kelas</label>
                <select name="id_kelas" id="id_kelas" class极
                <select name="id_kelas" id="id_kelas" class="form-input" required>
                    <option value="">Pilih Kelas</option>
                    @foreach($kelasList as $kelas)
                    <option value="{{ $kelas->id }}" {{ old('id_kelas') == $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama }}
                    </option>
                    @endforeach
                </select>
                @error('id_kelas')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="id_mapel" class="form-label">Mata Pelajaran</label>
                <select name="id_mapel" id="id_mapel" class="form-input" required>
                    <option value="">Pilih Mata Pelajaran</option>
                    @foreach($mataPelajaranList as $mapel)
                    <option value="{{ $mapel->id }}" {{ old('id_mapel') == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->nama }} ({{ $mapel->kategori->kategori }})
                    </option>
                    @endforeach
                </select>
                @error('id_mapel')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="id_guru" class="form-label">Guru</label>
                <select name="id_guru" id="id_guru" class="form-input" required>
                    <option value="">Pilih Guru</option>
                    @foreach($guruList as $guru)
                    <option value="{{ $guru->id }}" {{ old('id_guru') == $guru->id ? 'selected' : '' }}>
                        {{ $guru->name }}
                    </option>
                    @endforeach
                </select>
                @error('id_guru')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:极
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div>
                <label for="hari" class="form-label">Hari</label>
                <select name="hari" id="hari" class="form-input" required>
                    <option value="">Pilih Hari</option>
                    @foreach($hariList as $hari)
                    <option value="{{ $hari }}" {{ old('hari') == $hari ? 'selected' : '' }}>
                        {{ $hari }}
                    </option>
                    @endforeach
                </select>
                @error('hari')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="jamke" class="form-label">Jam Ke</label>
                <input type="number" name="jamke" id="jamke" 
                    class="form-input @error('jamke') border-red-500 @enderror" 
                    value="{{ old('jamke') }}" min="1" max="10" required>
                @error('jamke')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="jamawal" class="form-label">Jam Mulai</label>
                <input type="time" name="jamawal" id="jamawal" 
                    class="form-input @error('jamawal') border-red-500 @enderror" 
                    value="{{ old('jamawal') }}" required>
                @error('jamawal')
                    <p class="text-red-500极
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="mb-4">
            <label for="jamakhir" class="form-label">Jam Selesai</label>
            <input type="time" name="jamakhir" id="jamakhir" 
                class="form-input @error('jamakhir') border-red-500 @enderror" 
                value="{{ old('jamakhir') }}" required>
            @error('jamakhir')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-end space-x-3">
            <a href="{{ route('jadwal-pelajaran.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection