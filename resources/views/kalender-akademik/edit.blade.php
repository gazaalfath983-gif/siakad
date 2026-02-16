@extends('layouts.app')

@section('title', 'Edit Kalender Akademik')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-6">Edit Kalender Akademik</h3>

    @if ($errors->any())
        <div class="mb-4 text-red-600">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kalender-akademik.update', $kalenderAkademik->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="form-label">Acara</label>
            <input type="text" name="acara" value="{{ old('acara', $kalenderAkademik->acara) }}" 
                class="form-input w-full">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" value="{{ old('tanggal_awal', $kalenderAkademik->tanggal_awal) }}" 
                    class="form-input w-full">
            </div>
            <div>
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" value="{{ old('tanggal_akhir', $kalenderAkademik->tanggal_akhir) }}" 
                    class="form-input w-full">
            </div>
        </div>

        <div>
            <label class="form-label">Tahun Ajaran</label>
            <select name="id_tahunajaran" class="form-input w-full">
                @foreach($tahunAjaranList as $tahun)
                <option value="{{ $tahun->id }}" {{ $kalenderAkademik->id_tahunajaran == $tahun->id ? 'selected' : '' }}>
                    {{ $tahun->tahunajaran }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label">Jenis Kegiatan</label>
            <select name="id_kegiatan" class="form-input w-full">
                @foreach($jenisKegiatanList as $jenis)
                <option value="{{ $jenis->id }}" {{ $kalenderAkademik->id_kegiatan == $jenis->id ? 'selected' : '' }}>
                    {{ $jenis->jeniskegiatan }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="btn-primary">Update</button>
            <a href="{{ route('kalender-akademik.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
