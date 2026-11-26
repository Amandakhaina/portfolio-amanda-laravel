@extends('layouts.main')

@section('title', 'Kontak | Amanda Nazwa')

@section('content')

<main>

    <section class="section-heading container text-center py-5">
        <p class="eyebrow fw-semibold text-uppercase">Contact</p>
        <h1 class="display-5 fw-bold">Let's Connect.</h1>
        <p class="section-copy mx-auto mt-3">
            Jika punya pertanyaan, silakan hubungi melalui informasi di bawah ini.
        </p>
    </section>

    <section class="container pb-5">
        <div class="row g-4">

            <!-- Informasi Kontak -->
            <div class="col-12 col-md-5">
                <div class="contact-info p-4 p-lg-5 h-100">
                    <h2 class="h4">Let's connect!</h2>
                    <p>Terima kasih sudah mengunjungi portofolio saya.</p>

                    <p>
                        <strong>Gmail:</strong><br>
                        <a class="text-link" href="mailto:amandakhailunaz@gmail.com">
                            amandakhailunaz@gmail.com
                        </a>
                    </p>

                    <p>
                        <strong>GitHub:</strong><br>
                        <a class="text-link"
                           href="https://github.com/amandakhailunaz"
                           target="_blank"
                           rel="noopener noreferrer">
                            github.com/amandakhailunaz
                        </a>
                    </p>

                    <p class="mb-0">
                        <strong>Lokasi:</strong><br>
                        Jakarta, Indonesia
                    </p>
                </div>
            </div>

            <!-- Formulir Pesan -->
            <div class="col-12 col-md-7">
                <form class="contact-form p-4 p-lg-5"
                      action="{{ route('contact.send') }}"
                      method="POST">

                    @csrf

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            Periksa kembali data yang kamu isi.
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text"
                               class="form-control"
                               id="nama"
                               name="nama"
                               value="{{ old('nama') }}"
                               placeholder="Nama kamu"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="gmail" class="form-label">Gmail</label>
                        <input type="email"
                               class="form-control"
                               id="gmail"
                               name="gmail"
                               value="{{ old('gmail') }}"
                               placeholder="nama@gmail.com"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="isi" class="form-label">Pesan</label>
                        <textarea class="form-control"
                                  id="isi"
                                  name="isi"
                                  rows="5"
                                  placeholder="Tulis pesan..."
                                  required>{{ old('isi') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-pink">
                        Kirim Pesan
                    </button>

                    <p class="contact-description mt-3">
                        Ada pertanyaan atau ingin bekerja sama?
                        Kirimkan pesan melalui formulir di bawah ini.
                    </p>

                </form>
            </div>

        </div>
    </section>

</main>

@endsection
