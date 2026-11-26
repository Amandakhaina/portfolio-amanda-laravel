@extends('layouts.main')

@section('title', 'About Me | Amanda Nazwa')

@section('content')

<main>
    <section class="section-heading container text-center py-5">
        <p class="eyebrow fw-semibold text-uppercase">About Me</p>
        <h1 class="display-5 fw-bold">Let's Get to Know Me.</h1>
        <p class="mt-3">
            Kenali saya lebih dekat, mulai dari latar belakang,
            kemampuan, hingga hal-hal yang saya sukai.
        </p>
    </section>

    <section class="container pb-4">
        <div class="row align-items-center g-4">

            <div class="col-12 col-md-4 text-center">
                <img src="{{ asset('assets/amanda.jpg') }}"
                     class="img-fluid about-img"
                     alt="Foto Amanda Nazwa">
            </div>

            <div class="col-12 col-md-8">
                <div class="content-panel p-4 p-lg-5">

                    <h2 class="h3">Hi, I'm Amanda!</h2>

                    <p>
                        Saya Amanda Nazwa, mahasiswi Teknik Informatika
                        angkatan 2025 yang saat ini sedang mengembangkan
                        kemampuan di bidang teknologi dan informatika.
                    </p>

                    <p>
                        Saya berusaha terus belajar melalui tugas perkuliahan
                        dan proyek kecil. Saya percaya bahwa proses,
                        memperbaiki kesalahan, dan bekerja sama dapat
                        membantu saya untuk terus berkembang.
                    </p>

                    <h3 class="h5 mt-4">Informasi Singkat</h3>
                    <ul class="info-list">
                        <li><strong>Status:</strong> Mahasiswa aktif</li>
                        <li><strong>Bidang:</strong> Teknik Informatika</li>
                        <li><strong>Minat:</strong> Database, MySQL, dan Internet of Things</li>
                    </ul>

                    <h3 class="h5 mt-4">My Skills</h3>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge skill-badge">HTML &amp; CSS</span>
                        <span class="badge skill-badge">Python</span>
                        <span class="badge skill-badge">Database / MySQL</span>
                        <span class="badge skill-badge">Internet of Things</span>
                    </div>

                    <h3 class="h5 mt-4">My Hobbies</h3>
                    <ul class="info-list">
                        <li>Menyanyi</li>
                        <li>Mengikuti kegiatan sosial dan menjadi relawan</li>
                        <li>
                            Berkomunikasi dengan banyak orang melalui kegiatan
                            sebagai MC (Master of Ceremony).
                        </li>
                    </ul>

                    <h3 class="h5 mt-4">Tujuan Saya</h3>
                    <p>
                        Saya ingin mengasah kemampuan dalam bidang teknologi
                        dan mendapatkan pengalaman dari berbagai proyek.
                        Saya juga ingin terus belajar, mengembangkan kreativitas,
                        dan menciptakan karya yang bermanfaat bagi orang lain.
                    </p>

                    <div class="mt-4 d-flex flex-wrap align-items-center gap-3">
                        <a class="text-link"
                           href="https://github.com/amandakhailunaz-star"
                           target="_blank"
                           rel="noopener noreferrer">
                            Kunjungi GitHub ↗
                        </a>

                        <a class="btn btn-primary" href="{{ route('contact') }}">
                            Hubungi Saya
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>
</main>

@endsection
