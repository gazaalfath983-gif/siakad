@extends('layouts.app')

@section('title', 'Edit Jenis Kegiatan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-6">Edit Jenis Kegiatan</h3>

    @if ($errors->any())
        <div class="mb-4 text-red-600">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jenis-kegiatan.update', $jenisKegiatan->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="form-label">Nama Jenis Kegiatan</label>
            <input type="text" name="jeniskegiatan" 
                   value="{{ old('jeniskegiatan', $jenisKegiatan->jeniskegiatan) }}" 
                   class="form-input w-full">
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="btn-primary">Update</button>
            <a href="{{ route('jenis-kegiatan.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
