
@extends('layouts.main')

@section('title', 'Project | Amanda Nazwa')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <p class="text-uppercase fw-semibold">Project Saya</p>
        <h1 class="fw-bold">Hal yang Pernah Saya Buat</h1>
        <p class="text-muted">
            Berikut beberapa project yang pernah saya kerjakan.
        </p>
    </div>

    <div class="row g-4">

        @forelse ($projects as $project)

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">

                    @if ($project->image)
                        <img
                            src="{{ asset('storage/' . $project->image) }}"
                            class="card-img-top"
                            style="height: 220px; object-fit: cover;"
                            alt="{{ $project->title }}">
                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title fw-bold">
                            {{ $project->title }}
                        </h5>

                        <p class="card-text">
                            {{ $project->description }}
                        </p>

                        @if ($project->category)
                            <p class="text-muted small">
                                Kategori: {{ $project->category->name }}
                            </p>
                        @endif

                        <div class="mb-3">
                            @foreach ($project->technologies ?? [] as $technology)
                                <span class="badge bg-secondary">
                                    {{ $technology }}
                                </span>
                            @endforeach
                        </div>

                        @if ($project->is_featured)
                            <span class="badge bg-warning text-dark mb-3">
                                Project Unggulan
                            </span>
                        @endif

                        <div class="mt-auto">
                            @if ($project->project_url)
                                <a href="{{ $project->project_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-primary btn-sm">
                                    Lihat Project
                                </a>
                            @endif

                            @if ($project->github_url)
                                <a href="{{ $project->github_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-dark btn-sm">
                                    GitHub
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12 text-center py-5">
                <h4>Belum Ada Project</h4>
                <p class="text-muted">
                    Project akan ditampilkan di sini.
                </p>
            </div>

        @endforelse

    </div>
</div>

@endsection
