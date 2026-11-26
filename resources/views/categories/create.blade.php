@extends('layouts.main')

@section('title', 'Tambah Kategori')

@section('content')
    <h1>Tambah Kategori</h1>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <label for="name">Nama Kategori</label>
        <input type="text" id="name" name="name"
               value="{{ old('name') }}" required>

        <button type="submit">Simpan</button>
    </form>

    <a href="{{ route('admin.categories.index') }}">Kembali</a>
@endsection
