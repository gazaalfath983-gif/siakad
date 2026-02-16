@extends('layouts.app')

@section('title', 'Edit Kategori Pelajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-semibold mb-6">Edit Kategori Pelajaran</h3>

    @if ($errors->any())
        <div class="mb-4 text-red-600">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kategori-pelajaran.update', $kategoriPelajaran->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium">Nama Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori', $kategoriPelajaran->kategori) }}" 
                class="form-input w-full">
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="btn-primary">Update</button>
            <a href="{{ route('kategori-pelajaran.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
