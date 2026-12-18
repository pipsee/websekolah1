@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.user.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <a href="{{ route('user.galeri.index') }}" class="text-primary text-decoration-none">
                <i class="fa fa-arrow-left me-2"></i>Kembali ke Galeri
            </a>
            <header class="my-4">
                <p class="text-primary text-uppercase fw-medium mb-1">Dokumentasi</p>
                <h1 class="display-6 mb-2">{{ $galeri->judul }}</h1>
                @if ($galeri->deskripsi)
                    <p class="text-muted mb-0">{{ $galeri->deskripsi }}</p>
                @endif
            </header>

            @include('galeri.partials.photo-carousel', ['galeri' => $galeri])
        </div>
    </div>
@endsection
