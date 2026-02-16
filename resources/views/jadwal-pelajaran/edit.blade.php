@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Jadwal Pelajaran</h1>

    <form action="{{ route('jadwal-pelajaran.update', $jadwalPelajaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Hari</label>
            <select name="hari" class="form-select" required>
                @foreach($hariList as $hari)
                    <option value="{{ $hari }}" {{ $jadwalPelajaran->hari == $hari ? 'selected' : '' }}>
                        {{ $hari }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jam Ke</label>
            <input type="number" name="jamke" class="form-control" value="{{ $jadwalPelajaran->jamke }}" required>
        </div>

        <div class="mb-3">
            <label>Jam Awal</label>
            <input type="time" name="jamawal" class="form-control" value="{{ $jadwalPelajaran->jamawal }}" required>
        </div>

        <div class="mb-3">
            <label>Jam Akhir</label>
            <input type="time" name="jamakhir" class="form-control" value="{{ $jadwalPelajaran->jamakhir }}" required>
        </div>

        <div class="mb-3">
            <label>Kelas</label>
            <select name="id_kelas" class="form-select" required>
                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas->id }}" {{ $jadwalPelajaran->id_kelas == $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Mata Pelajaran</label>
            <select name="id_mapel" class="form-select" required>
                @foreach($mataPelajaranList as $mapel)
                    <option value="{{ $mapel->id }}" {{ $jadwalPelajaran->id_mapel == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->namamapel }} ({{ $mapel->kategori->kategori }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Guru</label>
            <select name="id_guru" class="form-select">
                <option value="">-- Pilih Guru --</option>
                @foreach($guruList as $guru)
                    <option value="{{ $guru->id }}" {{ $jadwalPelajaran->id_guru == $guru->id ? 'selected' : '' }}>
                        {{ $guru->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tahun Ajaran</label>
            <select name="id_tahunajaran" class="form-select" required>
                @foreach($tahunAjaranList as $ta)
                    <option value="{{ $ta->id }}" {{ $jadwalPelajaran->id_tahunajaran == $ta->id ? 'selected' : '' }}>
                        {{ $ta->tahunajaran }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('jadwal-pelajaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
