@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Kelas</h1>

    <p><b>Nama Kelas:</b> {{ $kelas->nama }}</p>
    <p><b>Total Jadwal:</b> {{ $kelas->jadwal_pelajaran_count }}</p>
    <p><b>Total Kurikulum:</b> {{ $kelas->kurikulum_count }}</p>

    <a href="{{ route('kelas.index') }}">Kembali</a>
</div>
@endsection
