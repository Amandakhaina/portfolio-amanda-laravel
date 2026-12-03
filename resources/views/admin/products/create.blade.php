@extends('layouts.main')

@section('title', 'Tambah Project')

@section('content')

<div class="container py-5">

    <h1 class="fw-bold mb-4">Tambah Project</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.projects.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Project</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Project</label>
            <input type="file"
                   name="image"
                   class="form-control"
                   accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                <option value="">Pilih Kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Teknologi</label>
            <input type="text"
                   name="technologies"
                   class="form-control"
                   placeholder="HTML, CSS, Bootstrap, Laravel"
                   value="{{ old('technologies') }}">
            <small class="text-muted">
                Pisahkan setiap teknologi menggunakan koma.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">Link Project</label>
            <input type="url"
                   name="project_url"
                   class="form-control"
                   value="{{ old('project_url') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Link GitHub</label>
            <input type="url"
                   name="github_url"
                   class="form-control"
                   value="{{ old('github_url') }}">
        </div>

        <div class="form-check mb-4">
            <input type="checkbox"
                   name="is_featured"
                   value="1"
                   class="form-check-input"
                   id="is_featured">

            <label class="form-check-label" for="is_featured">
                Jadikan Project Unggulan
            </label>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Project
        </button>

        <a href="{{ route('admin.projects.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
