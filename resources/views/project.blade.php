@extends('layouts.main')

@section('title', 'Project | Amanda Nazwa')

@section('content')

<main>
    <section class="section-heading container text-center py-5">
        <p class="eyebrow fw-semibold text-uppercase">Project Saya</p>
        <h1 class="display-5 fw-bold">Hal yang pernah saya buat</h1>
        <p class="section-copy mx-auto mt-3">
            Berikut beberapa project nya :
        </p>
    </section>

    <section class="container pb-5">
        <div class="row g-4">

            <!-- Project 1 -->
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card project-card h-100">
                    <img src="{{ asset('assets/web_port.png') }}"
                         class="card-img-top project-img"
                         alt="Tampilan website portofolio">

                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title">Portfolio Website</h2>

                        <p class="card-text">
                            Website pribadi untuk memperkenalkan profil,
                            keterampilan, hobi, dan karya saya.
                        </p>

                        <div class="mt-auto">
                            <span class="badge skill-badge">HTML</span>
                            <span class="badge skill-badge">CSS</span>
                            <span class="badge skill-badge">Bootstrap 5</span>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Project 2 -->
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card project-card h-100">
                    <img src="{{ asset('assets/web_restaurant.jpg') }}"
                         class="card-img-top project-img"
                         alt="Tampilan website restoran">

                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title">Restaurant Website</h2>

                        <p class="card-text">
                            Website restoran dengan fitur informasi menu,
                            reservasi, dan pengelolaan data.
                        </p>

                        <div class="mt-auto">
                            <span class="badge skill-badge">Python</span>
                            <span class="badge skill-badge">Flask</span>
                            <span class="badge skill-badge">MySQL</span>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Project 3 -->
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card project-card h-100">
                    <img src="{{ asset('assets/database_minyakjelantah.jpeg') }}"
                         class="card-img-top project-img"
                         alt="Tampilan Database">

                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title">Database/MySQL</h2>

                        <p class="card-text">
                            Menyimpan data aplikasi web, sistem manajemen
                            konten (yang pernah saya buat adalah database
                            aplikasi penyetoran minyak jelantah).
                        </p>

                        <div class="mt-auto">
                            <span class="badge skill-badge">MySQL</span>
                            <span class="badge skill-badge">Database</span>
                            <span class="badge skill-badge">Networking</span>
                        </div>
                    </div>
                </article>
            </div>

        </div>
    </section>
</main>

@endsection
