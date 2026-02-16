@extends('layouts.app')

@section('title', 'Edit Tahun Ajaran')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h3 class="text-xl font-semibold mb-6">Edit Tahun Ajaran</h3>

    <form action="{{ route('tahun-ajaran.update', $tahunAjaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="tahunajaran" class="form-label">Tahun Ajaran</label>
            <input type="text" name="tahunajaran" id="tahunajaran"
                class="form-input @error('tahunajaran') border-red-500 @enderror"
                value="{{ old('tahunajaran', $tahunAjaran->tahunajaran) }}" required>
            @error('tahunajaran')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" name="status" value="1"
                    class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                    {{ old('status', $tahunAjaran->status) ? 'checked' : '' }}>
                <span class="ml-2 text-gray-700">Jadikan tahun ajaran aktif</span>
            </label>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('tahun-ajaran.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Perbarui
            </button>
        </div>
    </form>
</div>
@endsection
