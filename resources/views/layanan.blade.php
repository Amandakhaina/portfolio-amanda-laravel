@extends('layouts.main')

@section('title', 'Layanan | Amanda Nazwa')

@section('content')
<main>
    <section class="section-heading container text-center py-5">
        <p class="eyebrow fw-semibold text-uppercase">Layanan</p>

        <h1 class="display-5 fw-bold">
            Apa yang Bisa Saya Bantu?
        </h1>

        <p class="section-copy mx-auto mt-3">
            Informasi mengenai bidang yang sedang saya pelajari dan kembangkan.
        </p>
    </section>

    <section class="container pb-5">
        <div class="row g-4">

            @forelse($services as $service)
                <div class="col-md-4">
                    <div class="content-panel p-4 h-100">

                        @if($service->icon)
                            <div class="mb-3">
                                <i class="{{ $service->icon }} fs-2"></i>
                            </div>
                        @endif

                        <h2 class="h5">
                            {{ $service->name }}
                        </h2>

                        <p class="mb-0">
                            {{ $service->description }}
                        </p>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="content-panel p-4">
                        <h2 class="h5">Belum Ada Layanan</h2>
                        <p class="mb-0">
                            Silakan kunjungi kembali nanti untuk melihat layanan terbaru.
                        </p>
                    </div>
                </div>
            @endforelse

        </div>
    </section>
</main>
@endsection
