@extends('layouts.main')

@section('title', 'Daftar Project')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Daftar Project</h1>
            <p class="text-muted">Kelola project portofolio Amanda.</p>
        </div>

        <a href="{{ route('admin.projects.create') }}"
           class="btn btn-primary">
            + Tambah Project
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Project</th>
                    <th>Kategori</th>
                    <th>Unggulan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if ($project->image)
                                <img
                                    src="{{ asset('storage/' . $project->image) }}"
                                    width="80"
                                    alt="{{ $project->title }}">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $project->title }}</td>

                        <td>
                            {{ $project->category->name ?? '-' }}
                        </td>

                        <td>
                            {{ $project->is_featured ? 'Ya' : 'Tidak' }}
                        </td>

                        <td>
                            <a href="{{ route('admin.projects.edit', $project->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus project ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            Belum ada project yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
