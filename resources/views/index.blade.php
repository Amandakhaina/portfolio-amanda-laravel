@extends('layouts.main')

@section('title', 'Home | Amanda Nazwa')

@section('content')

<!-- Hero -->
<section class="hero py-5">
    <div class="container py-4">
        <div class="row align-items-center">

            <div class="col-lg-7">
                <p class="eyebrow fw-bold mb-2">
                    Mahasiswi Teknik Informatika 2025
                </p>

                <h1 class="display-4 fw-bold mb-4">
                    Halo, Saya <span>Amanda Nazwa</span>
                </h1>

                <p class="lead mb-4">
                    Saya tertarik dengan teknologi, pengembangan website,
                    dan dunia digital. Saya senang mempelajari hal-hal baru
                    serta mengembangkan kemampuan melalui berbagai proyek.
                </p>

                <a href="{{ route('about') }}"
                   class="btn btn-brown px-4 py-2 me-2">
                    Tentang Saya
                </a>

                <a href="{{ route('project') }}"
                   class="btn btn-outline-brown px-4 py-2">
                    Lihat Project
                </a>
            </div>

            <!-- Foto Profil Amanda -->
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <img
                    src="{{ asset('assets/amandakhailu.jpeg') }}"
                    alt="Foto Amanda Nazwa"
                    class="profile-img"
                >
            </div>

        </div>
    </div>
</section>

<!-- Welcome -->
<section class="welcome py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Welcome to My Portfolio</h2>

        <p class="section-copy mx-auto mb-4">
            Website ini merupakan tempat untuk memperkenalkan diri,
            menampilkan proyek yang telah saya kerjakan, serta
            membagikan kemampuan dan pengalaman saya di bidang teknologi.
        </p>

        <a href="{{ route('contact') }}"
           class="btn btn-pink px-4 py-2">
            Hubungi Saya
        </a>
    </div>
</section>

<!-- Layanan -->
<section class="container py-5">
    <div class="text-center section-heading mb-4">
        <p class="eyebrow fw-bold">Apa yang Saya Pelajari</p>
        <h1 class="fw-bold">Layanan Saya</h1>
        <p class="text-muted">
            Beberapa bidang yang saya pelajari dan kembangkan.
        </p>
    </div>

    <div class="row g-4">
        @forelse($services as $service)
            <div class="col-md-4">
                <div class="content-panel p-4 h-100 text-center">

                    @if($service->icon)
                        <div class="mb-3 fs-1" style="color: var(--pink);">
                            <i class="{{ $service->icon }}"></i>
                        </div>
                    @endif

                    <h2 class="h5 fw-bold">
                        {{ $service->name }}
                    </h2>

                    <p class="mb-0">
                        {{ $service->description }}
                    </p>

                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>Belum ada layanan yang tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('layanan') }}" class="btn btn-outline-brown px-4">
            Lihat Semua Layanan
        </a>
    </div>
</section>

@endsection
