@extends('layouts.frontend.page')

@section('title', 'Dokumentasi ' . $organisasi['nama'])

@section('konten')
    <section class="container-xxl py-5 bg-light organization-gallery-page">
        <div class="container">
            <a href="{{ route('index') }}#organizations" class="d-inline-flex align-items-center text-primary text-decoration-none mb-4">
                <i class="fa fa-arrow-left me-2" aria-hidden="true"></i>Kembali ke organisasi
            </a>

            <header class="mb-5">
                <p class="fw-medium text-uppercase text-primary mb-2">Dokumentasi Organisasi</p>
                <h1 class="display-5 mb-0">{{ $organisasi['nama'] }}</h1>
                <p class="text-muted mt-3 mb-0">{{ $organisasi['deskripsi'] }}</p>
            </header>

            <div class="row g-4">
                @forelse ($organisasi['gambar'] as $index => $gambar)
                    <div class="col-sm-6 col-lg-4">
                        <figure class="organization-gallery-item h-100 mb-0 p-3 bg-white rounded-3 shadow-sm">
                            <img class="organization-gallery-photo"
                                src="{{ $gambar['url'] }}"
                                alt="Dokumentasi {{ $organisasi['nama'] }} {{ $index + 1 }}">
                            <figcaption class="pt-3 text-center fw-medium">
                                {{ $organisasi['nama'] }} — Foto {{ $index + 1 }}
                            </figcaption>
                        </figure>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="organization-gallery-empty p-5 bg-white rounded-3 shadow-sm text-center" role="status">
                            <i class="fa fa-image text-primary mb-3" aria-hidden="true"></i>
                            <p class="mb-0">Dokumentasi {{ $organisasi['nama'] }} belum tersedia.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
