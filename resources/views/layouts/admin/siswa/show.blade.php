@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.admin.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <a href="{{ route('admin.siswa.index') }}" class="text-primary text-decoration-none">
                    <i class="fa fa-arrow-left me-2"></i>Kembali ke Data Siswa
                </a>
                <p class="text-primary text-uppercase fw-medium mt-3 mb-1">Administrator</p>
                <h1 class="display-6 mb-0">Detail Siswa</h1>
            </div>
            <section class="card border-0 shadow-sm">
                @if ($siswa->foto)
                    <img src="{{ app(\App\Support\PublicFileStorage::class)->url($siswa->foto) }}" alt="Foto {{ $siswa->nama_siswa }}"
                        class="card-img-top" style="max-height: 360px; object-fit: contain;">
                @endif
                <dl class="card-body row mb-0">
                    <dt class="col-sm-4">Nama Siswa</dt>
                    <dd class="col-sm-8">{{ $siswa->nama_siswa }}</dd>
                    <dt class="col-sm-4">Kelas</dt>
                    <dd class="col-sm-8">{{ $siswa->kelas }}</dd>
                    <dt class="col-sm-4">Guru Pembimbing</dt>
                    <dd class="col-sm-8">{{ $siswa->guru->nama_guru }}</dd>
                </dl>
                <div class="card-footer bg-white border-0">
                    <a href="{{ route('admin.siswa.edit', $siswa) }}" class="btn btn-primary">Edit Siswa</a>
                </div>
            </section>
        </div>
    </div>
@endsection
