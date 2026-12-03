@extends('layouts.main')

@section('title', 'Edit Layanan')

@section('content')
<div class="container py-5">

    <h1 class="fw-bold mb-4">Edit Layanan</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Layanan</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $service->name) }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea
                name="description"
                class="form-control"
                rows="4">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Icon</label>
            <input
                type="text"
                name="icon"
                class="form-control"
                value="{{ old('icon', $service->icon) }}">
        </div>

        <div class="form-check mb-4">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="form-check-input"
                id="is_active"
                {{ old('is_active', $service->is_active) ? 'checked' : '' }}>

            <label class="form-check-label" for="is_active">
                Aktifkan layanan
            </label>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>

</div>
@endsection
