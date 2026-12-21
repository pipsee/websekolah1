@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.admin.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-11">
            <header class="mb-4">
                <a href="{{ route('admin.galeri.index') }}"
                    class="d-inline-flex align-items-center text-primary text-decoration-none mb-3">
                    <i class="fa fa-arrow-left me-2" aria-hidden="true"></i>Kembali ke Galeri
                </a>

                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <p class="text-primary text-uppercase fw-medium mb-1">Detail Galeri</p>
                        <h1 class="display-6 mb-2">{{ $galeri->judul }}</h1>
                        <p class="text-muted small mb-0">
                            <i class="fa fa-images me-1" aria-hidden="true"></i>
                            {{ $galeri->details->count() }} foto
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('galeri.show', $galeri->slug) }}" target="_blank" rel="noopener"
                            class="btn btn-outline-primary">
                            <i class="fa fa-external-link-alt me-2" aria-hidden="true"></i>Lihat Publik
                        </a>
                        <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn btn-primary">
                            <i class="fa fa-edit me-2" aria-hidden="true"></i>Edit Galeri
                        </a>
                    </div>
                </div>

                @if ($galeri->deskripsi)
                    <p class="text-muted mt-3 mb-0">{{ $galeri->deskripsi }}</p>
                @endif
            </header>

            @if ($galeri->details->isEmpty())
                <div class="alert alert-light border text-center" role="status">
                    Galeri ini belum memiliki foto.
                </div>
            @else
                <div class="row g-3">
                    @foreach ($galeri->details as $detail)
                        <div class="col-6 col-md-4 col-xl-3">
                            <figure class="card h-100 border-0 shadow-sm mb-0">
                                <a href="{{ app(\App\Support\PublicFileStorage::class)->url($detail->foto) }}" target="_blank" rel="noopener"
                                    aria-label="Buka foto {{ $loop->iteration }} dalam ukuran asli">
                                    <img src="{{ app(\App\Support\PublicFileStorage::class)->url($detail->foto) }}"
                                        alt="Foto {{ $galeri->judul }} {{ $loop->iteration }}"
                                        class="card-img-top"
                                        style="height: 200px; object-fit: cover;"
                                        loading="lazy">
                                </a>
                                <figcaption class="card-body py-2 text-muted small">
                                    Foto {{ $loop->iteration }}
                                </figcaption>
                            </figure>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
