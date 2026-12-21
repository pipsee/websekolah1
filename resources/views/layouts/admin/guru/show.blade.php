@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.admin.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <a href="{{ route('admin.guru.index') }}" class="text-primary text-decoration-none">
                    <i class="fa fa-arrow-left me-2"></i>Kembali ke Data Guru
                </a>
                <p class="text-primary text-uppercase fw-medium mt-3 mb-1">Administrator</p>
                <h1 class="display-6 mb-0">Detail Guru</h1>
            </div>
            <section class="card border-0 shadow-sm">
                @if ($guru->foto)
                    <img src="{{ app(\App\Support\PublicFileStorage::class)->url($guru->foto) }}" alt="Foto {{ $guru->nama_guru }}"
                        class="card-img-top" style="max-height: 360px; object-fit: contain;">
                @endif
                <dl class="card-body row mb-0">
                    <dt class="col-sm-4">Nama Guru</dt>
                    <dd class="col-sm-8">{{ $guru->nama_guru }}</dd>
                    <dt class="col-sm-4">Bidang</dt>
                    <dd class="col-sm-8">{{ $guru->bidang }}</dd>
                    <dt class="col-sm-4">Alamat</dt>
                    <dd class="col-sm-8">{{ $guru->alamat }}</dd>
                    <dt class="col-sm-4">No. HP</dt>
                    <dd class="col-sm-8">{{ $guru->no_hp }}</dd>
                </dl>
                <div class="card-footer bg-white border-0">
                    <a href="{{ route('admin.guru.edit', $guru) }}" class="btn btn-primary">Edit Guru</a>
                </div>
            </section>
        </div>
    </div>
@endsection
