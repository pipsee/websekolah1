@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.admin.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <section class="bg-dark text-white p-4 p-md-5">
                <p class="text-primary text-uppercase fw-medium mb-2">Administrator</p>
                <h1 class="display-6 text-white mb-2">Selamat datang, {{ Auth::user()->name }}</h1>
                <p class="mb-4">Kelola galeri dan foto website melalui menu admin.</p>
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-primary px-4 py-3">
                    <i class="fa fa-images me-2"></i>Kelola Galeri
                </a>
            </section>
        </div>
    </div>
@endsection
