@extends('layouts.main')

@section('title', 'Project | Amanda Nazwa')

@section('content')

<main>
    <section class="section-heading container text-center py-5">
        <p class="eyebrow fw-semibold text-uppercase">Project Saya</p>
        <h1 class="display-5 fw-bold">Hal yang pernah saya buat</h1>
        <p class="section-copy mx-auto mt-3">
            Berikut beberapa project yang pernah saya kerjakan.
        </p>
    </section>

    <section class="container pb-5">

        {{-- FILTER KATEGORI --}}
        <form action="{{ route('project') }}" method="GET"
              class="row justify-content-center align-items-center g-2 mb-4">

            <div class="col-12 col-md-5">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    Filter
                </button>
            </div>

            <div class="col-auto">
                <a href="{{ route('project') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="row g-4">

            {{-- PROJECT LAMA: PORTFOLIO WEBSITE --}}
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card project-card h-100">
                    <img src="{{ asset('assets/web_port.png') }}"
                         class="card-img-top project-img"
                         alt="Portfolio Website">

                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title">Portfolio Website</h2>
                        <p class="card-text">
                            Website portofolio pribadi untuk memperkenalkan
                            diri, menampilkan kemampuan, dan hasil project.
                        </p>
                        <div class="mt-auto">
                            <span class="badge skill-badge">HTML</span>
                            <span class="badge skill-badge">CSS</span>
                            <span class="badge skill-badge">Bootstrap</span>
                        </div>
                    </div>
                </article>
            </div>

            {{-- PROJECT LAMA: RESTAURANT WEBSITE --}}
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card project-card h-100">
                    <img src="{{ asset('assets/web_restaurant.jpg') }}"
                         class="card-img-top project-img"
                         alt="Restaurant Website">

                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title">Restaurant Website</h2>
                        <p class="card-text">
                            Website restoran untuk menampilkan informasi,
                            menu makanan, dan layanan restoran.
                        </p>
                        <div class="mt-auto">
                            <span class="badge skill-badge">HTML</span>
                            <span class="badge skill-badge">CSS</span>
                            <span class="badge skill-badge">Bootstrap</span>
                        </div>
                    </div>
                </article>
            </div>

            {{-- PROJECT LAMA: DATABASE MYSQL --}}
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card project-card h-100">
                    <img src="{{ asset('assets/database_minyakjelantah.jpeg') }}"
                         class="card-img-top project-img"
                         alt="Database MySQL">

                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title">Database/MySQL</h2>
                        <p class="card-text">
                            Project pengelolaan database untuk mendukung
                            penyimpanan dan pengolahan data.
                        </p>
                        <div class="mt-auto">
                            <span class="badge skill-badge">MySQL</span>
                            <span class="badge skill-badge">Database</span>
                        </div>
                    </div>
                </article>
            </div>

            {{-- PROJECT BARU DARI DATABASE --}}
            @forelse ($projects as $project)

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="card project-card h-100">

                        @if ($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}"
                                 class="card-img-top project-img"
                                 alt="{{ $project->title }}">
                        @endif

                        <div class="card-body d-flex flex-column">

                            <h2 class="h5 card-title">
                                {{ $project->title }}
                            </h2>

                            <p class="card-text">
                                {{ $project->description }}
                            </p>

                            @if ($project->category)
                                <p class="text-muted small">
                                    Kategori: {{ $project->category->name }}
                                </p>
                            @endif

                            <div class="mt-auto">
                                @foreach ($project->technologies ?? [] as $technology)
                                    <span class="badge skill-badge">
                                        {{ $technology }}
                                    </span>
                                @endforeach

                                @if ($project->is_featured)
                                    <div class="mt-2">
                                        <span class="badge bg-warning text-dark">
                                            Project Unggulan
                                        </span>
                                    </div>
                                @endif

                                <div class="mt-3">
                                    @if ($project->project_url)
                                        <a href="{{ $project->project_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-primary">
                                            Lihat Project
                                        </a>
                                    @endif

                                    @if ($project->github_url)
                                        <a href="{{ $project->github_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-dark">
                                            GitHub
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                </div>

            @empty
                @if (request()->filled('category'))
                    <div class="col-12 text-center py-4">
                        <p class="text-muted">
                            Belum ada project pada kategori ini.
                        </p>
                    </div>
                @endif
            @endforelse

        </div>
    </section>
</main>

@endsection
