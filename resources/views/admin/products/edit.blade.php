@extends('layouts.main')

@section('title', 'Edit Project')

@section('content')

<div class="container py-5">

    <h1 class="fw-bold mb-4">Edit Project</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.projects.update', $project->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Project</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title', $project->title) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Project</label>

            @if ($project->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $project->image) }}"
                         width="150"
                         alt="{{ $project->title }}">
                </div>
            @endif

            <input type="file"
                   name="image"
                   class="form-control"
                   accept="image/*">

            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti gambar.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                <option value="">Pilih Kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}>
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
                   value="{{ old('technologies', is_array($project->technologies) ? implode(', ', $project->technologies) : '') }}"
                   placeholder="HTML, CSS, Bootstrap, Laravel">

            <small class="text-muted">
                Pisahkan teknologi menggunakan koma.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">Link Project</label>
            <input type="url"
                   name="project_url"
                   class="form-control"
                   value="{{ old('project_url', $project->project_url) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Link GitHub</label>
            <input type="url"
                   name="github_url"
                   class="form-control"
                   value="{{ old('github_url', $project->github_url) }}">
        </div>

        <div class="form-check mb-4">
            <input type="checkbox"
                   name="is_featured"
                   value="1"
                   class="form-check-input"
                   id="is_featured"
                   {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}>

            <label class="form-check-label" for="is_featured">
                Project Unggulan
            </label>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.projects.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
