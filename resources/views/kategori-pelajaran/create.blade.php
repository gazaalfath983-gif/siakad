@extends('layouts.app')

@section('title', 'Tambah Kategori Pelajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-6">Tambah Kategori Pelajaran</h3>

    @if ($errors->any())
        <div class="mb-4 text-red-600">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kategori-pelajaran.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block font-medium">Nama Kategori</label>
<input type="text" name="kategori" maxlength="100" class="form-control" value="{{ old('kategori') }}" />

        </div>

        <div class="flex space-x-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('kategori-pelajaran.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
