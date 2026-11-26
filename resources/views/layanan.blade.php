@extends('layouts.main')

@section('title', 'Layanan | Amanda Nazwa')

@section('content')
<main>
    <section class="section-heading container text-center py-5">
        <p class="eyebrow fw-semibold text-uppercase">Layanan</p>
        <h1 class="display-5 fw-bold">Apa yang Bisa Saya Bantu?</h1>
        <p class="section-copy mx-auto mt-3">
            Informasi mengenai bidang yang sedang saya pelajari dan kembangkan.
        </p>
    </section>

    <section class="container pb-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="content-panel p-4 h-100">
                    <h2 class="h5">Web Development</h2>
                    <p>Mempelajari pembuatan dan pengembangan website menggunakan HTML, CSS, dan Bootstrap.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="content-panel p-4 h-100">
                    <h2 class="h5">Database</h2>
                    <p>Mempelajari pengelolaan dan penyimpanan data menggunakan MySQL.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="content-panel p-4 h-100">
                    <h2 class="h5">Internet of Things</h2>
                    <p>Mempelajari teknologi yang menghubungkan perangkat dengan internet.</p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection