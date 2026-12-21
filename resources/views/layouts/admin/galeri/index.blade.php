@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.admin.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <p class="text-primary text-uppercase fw-medium mb-1">Administrator</p>
                    <h1 class="display-6 mb-0">Galeri</h1>
                </div>
                <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary px-4 py-3">
                    <i class="fa fa-plus me-2"></i>Tambah Galeri
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm" role="alert">
                    <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if ($galeris->isEmpty())
                <section class="card border-0 shadow-sm">
                    <div class="card-body text-muted">Belum ada data galeri.</div>
                </section>
            @else
                <div class="row g-4">
                    @foreach ($galeris as $galeri)
                        <div class="col-md-6 col-xl-4">
                            <article class="card h-100 border-0 shadow-sm">
                                @if ($galeri->details->isNotEmpty())
                                    <img src="{{ app(\App\Support\PublicFileStorage::class)->url($galeri->details->first()->foto) }}"
                                        alt="Foto {{ $galeri->judul }}" class="card-img-top"
                                        style="height: 220px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center text-muted"
                                        style="height: 220px;">
                                        Belum ada foto
                                    </div>
                                @endif

                                <div class="card-body">
                                    <h2 class="h5 card-title mb-2">{{ $galeri->judul }}</h2>
                                    <p class="text-muted small mb-2">
                                        <i class="fa fa-images me-1"></i>{{ $galeri->details->count() }} foto
                                    </p>
                                    <a href="{{ route('galeri.show', $galeri->slug) }}" target="_blank"
                                        rel="noopener" class="small text-break">
                                        {{ url('/galeri/'.$galeri->slug) }}
                                    </a>
                                </div>

                                <div class="card-footer bg-white border-0 pt-0">
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('admin.galeri.show', $galeri) }}"
                                            class="btn btn-sm btn-outline-primary">Detail</a>
                                        <a href="{{ route('admin.galeri.edit', $galeri) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form method="POST" action="{{ route('admin.galeri.destroy', $galeri) }}"
                                            onsubmit="return confirm('Hapus galeri ini beserta semua fotonya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $galeris->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
