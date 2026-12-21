@extends('layouts.frontend.page')

@section('konten')
    <section class="container-xxl py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <header class="mb-4">
                        <p class="text-primary text-uppercase fw-medium mb-1">Dokumentasi</p>
                        <h1 class="display-6 mb-0">Galeri</h1>
                    </header>

                    @if ($galeris->isEmpty())
                        <section class="bg-white border p-4">
                            <p class="text-muted mb-0">Belum ada foto galeri.</p>
                        </section>
                    @else
                        <div class="row g-4">
                            @foreach ($galeris as $galeri)
                                <div class="col-sm-6 col-xl-4">
                                    <article class="card h-100 border-0 shadow-sm">
                                        <a href="{{ route('galeri.show', $galeri->slug) }}"
                                            aria-label="Lihat galeri {{ $galeri->judul }}">
                                            @if ($galeri->details->isNotEmpty())
                                                <img src="{{ app(\App\Support\PublicFileStorage::class)->url($galeri->details->first()->foto) }}"
                                                    alt="Foto {{ $galeri->judul }}" class="card-img-top"
                                                    style="height: 230px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center text-muted"
                                                    style="height: 230px;">
                                                    Belum ada foto
                                                </div>
                                            @endif
                                        </a>
                                        <div class="card-body d-flex flex-column">
                                            <h2 class="h5 card-title">{{ $galeri->judul }}</h2>
                                            @if ($galeri->deskripsi)
                                                <p class="card-text text-muted flex-grow-1">
                                                    {{ \Illuminate\Support\Str::limit($galeri->deskripsi, 110) }}
                                                </p>
                                            @else
                                                <div class="flex-grow-1"></div>
                                            @endif
                                            <p class="text-muted small mb-3">
                                                <i class="fa fa-images me-1"></i>{{ $galeri->details->count() }} foto
                                            </p>
                                            <a href="{{ route('galeri.show', $galeri->slug) }}"
                                                class="btn btn-outline-primary align-self-start">Lihat Galeri</a>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">{{ $galeris->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
