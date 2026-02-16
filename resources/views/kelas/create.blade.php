@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Kelas</h1>

    @if ($errors->any())
        <div style="color: red">
            <ul>
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kelas.store') }}" method="POST">
        @csrf
        <label>Nama Kelas:</label><br>
        <input type="text" name="nama" value="{{ old('nama') }}"><br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('kelas.index') }}">Batal</a>
    </form>
</div>
@endsection
