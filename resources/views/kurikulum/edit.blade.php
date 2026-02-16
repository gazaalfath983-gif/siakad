@extends('layouts.app')

@section('title', 'Edit Kurikulum')

@section('content')
<div class极
@extends('layouts.app')

@section('title', 'Edit Kurikulum')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-3xl mx-auto">
    <h3 class="text-xl font-semibold mb极
    <h3 class="text-xl font-semibold mb-6">Edit Kurikulum</h3>

    <form action="{{ route('kurikulum.update', $kurikulum->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="id_tahunajaran" class="form-label">Tahun Ajaran</label>
                <select name="id_tahunajaran" id="id_tahunajaran" class="form-input" required>
                    <option value="">Pilih Tahun Ajaran</option>
                    @foreach($tahunAjaranList as $tahun)
                    <option value="{{ $tahun->id }}" {{ old('id_tahunajaran', $kurikulum->id_tahunajaran) == $tahun->id ? 'selected' : '' }}>
                        {{ $tahun->tahunajaran }}
                    </option>
                    @endforeach
                </select>
                @error('id_tahunajaran')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for极
                <label for="id_kelas" class="form-label">Kelas</label>
                <select name="id_kelas" id="id_kelas" class="form-input" required>
                    <option value="">Pilih Kelas</option>
                    @foreach($kelasList as $kelas)
                    <option value="{{ $kelas->id }}" {{ old('id_kelas', $kurikulum->id_kelas) == $kelas->id ? 'selected' : '' }}>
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
                    <option value="{{ $mapel->id }}" {{ old('id_mapel', $kurikulum->id_mapel) == $mapel->极
                    <option value="{{ $mapel->id }}" {{ old('id_mapel', $kurikulum->id_mapel) == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->nama }} ({{ $mapel->kategori->kategori }})
                    </option>
                    @endforeach
                </select>
                @极
                @error('id_mapel')
                    <p极
                    <p class="text-red-500 text-sm mt-极
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="totaljam" class="form-label">Total Jam</label>
                <input type="number" name="totaljam" id="totaljam" 
                    class="form-input @error('totaljam') border-red-500 @enderror" 
                    value="{{ old('totaljam', $kurikulum->totaljam) }}" min="1" max="20" required>
                @error('totaljam')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="flex justify-end space-x-3">
            <a href="{{ route('kurikulum.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Perbarui
            </button>
        </div>
    </form>
</div>
@endsection