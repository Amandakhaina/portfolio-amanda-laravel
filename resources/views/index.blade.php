@extends('layouts.main')

@section('title', 'Beranda | Amanda Nazwa')

@section('content')
<main>
  <section class="hero py-5">
    <div class="container py-lg-5">
      <div class="row align-items-center g-5">

        <div class="col-12 col-md-7">
          <p class="eyebrow fw-semibold text-uppercase mb-2">Halo, I'm</p>

          <h1 class="display-3 fw-bold mb-3">
            Amanda <span>Nazwa.</span>
          </h1>

          <h2 class="h4 mb-3">Mahasiswi Teknik Informatika 2025</h2>

          <p class="lead mb-4">
            Saya tertarik dengan teknologi, pengembangan website, dan dunia digital.
            Saya senang mempelajari hal baru serta mengembangkan kemampuan melalui
            berbagai proyek yang sudah saya buat.
          </p>

          <a href="{{ route('about') }}" class="btn btn-brown btn-lg me-2 mb-2">About me</a>
          <a href="{{ route('project') }}" class="btn btn-outline-brown btn-lg mb-2">Lihat Project</a>
        </div>

        <div class="col-12 col-md-5 text-center">
          <img src="{{ asset('assets/amandakhailu.jpeg') }}"
               class="img-fluid profile-img"
               alt="Foto profil Amanda Nazwa">
        </div>

      </div>
    </div>
  </section>

  <section class="welcome py-5">
    <div class="container text-center py-3">
      <p class="eyebrow fw-semibold text-uppercase">Welcome to my portfolio</p>

      <h2 class="display-6 fw-semibold">Belajar dan terus berkembang.</h2>

      <p class="mx-auto mt-3 section-copy">
        Website ini berisi informasi singkat tentang saya, skills, hobi,
        dan beberapa proyek yang pernah saya kerjakan.
      </p>
    </div>
  </section>
</main>
@endsection
