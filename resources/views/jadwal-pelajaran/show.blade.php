@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Jadwal Pelajaran</h1>

    <table class="table table-bordered">
        <tr><th>Hari</th><td>{{ $jadwalPelajaran->hari }}</td></tr>
        <tr><th>Jam Ke</th><td>{{ $jadwalPelajaran->jamke }}</td></tr>
        <tr><th>Jam Awal</th><td>{{ $jadwalPelajaran->jamawal }}</td></tr>
        <tr><th>Jam Akhir</th><td>{{ $jadwalPelajaran->jamakhir }}</td></tr>
        <tr><th>Kelas</th><td>{{ $jadwalPelajaran->kelas->nama }}</td></tr>
        <tr><th>Mata Pelajaran</th><td>{{ $jadwalPelajaran->mataPelajaran->namamapel }}</td></tr>
        <tr><th>Guru</th><td>{{ $jadwalPelajaran->guru?->name ?? '-' }}</td></tr>
        <tr><th>Tahun Ajaran</th><td>{{ $jadwalPelajaran->tahunAjaran->tahunajaran }}</td></tr>
    </table>

    <a href="{{ route('jadwal-pelajaran.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
