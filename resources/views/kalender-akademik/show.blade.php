@extends('layouts.app')

@section('title', 'Detail Kalender Akademik')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-6">Detail Kalender Akademik</h3>

    <div class="space-y-3">
        <p><strong>Acara:</strong> {{ $kalenderAkademik->acara }}</p>
        <p><strong>Tanggal:</strong> 
            {{ \Carbon\Carbon::parse($kalenderAkademik->tanggal_awal)->format('d M Y') }} -
            {{ \Carbon\Carbon::parse($kalenderAkademik->tanggal_akhir)->format('d M Y') }}
        </p>
        <p><strong>Tahun Ajaran:</strong> {{ $kalenderAkademik->tahunAjaran->tahunajaran }}</p>
        <p><strong>Jenis Kegiatan:</strong> {{ $kalenderAkademik->jenisKegiatan->jeniskegiatan }}</p>
    </div>

    <div class="mt-6 flex space-x-2">
        @can('isAdmin')
        <a href="{{ route('kalender-akademik.edit', $kalenderAkademik->id) }}" class="btn-primary">Edit</a>
        <form action="{{ route('kalender-akademik.destroy', $kalenderAkademik->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Hapus data ini?')" class="btn-danger">
                Hapus
            </button>
        </form>
        @endcan
        <a href="{{ route('kalender-akademik.index') }}" class="btn-secondary">Kembali</a>
    </div>
</div>
@endsection
