@extends('layouts.frontend.page')

@section('title', $jurusan['nama'] . ' | Program Keahlian')

@section('konten')
    <section id="program-detail" class="container-xxl py-5 bg-light">
        <div class="container">
            <a href="{{ route('index') }}#projects" class="d-inline-flex align-items-center text-primary text-decoration-none mb-4">
                <i class="fa fa-arrow-left me-2"></i>Kembali ke daftar jurusan
            </a>

            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <img class="img-fluid w-100 rounded-3 shadow program-detail-image"
                        src="{{ asset('frontend/img/' . $jurusan['gambar']) }}"
                        alt="Kegiatan {{ $jurusan['nama'] }}">
                </div>

                <div class="col-lg-6">
                    <p class="fw-medium text-uppercase text-primary mb-2">Program Keahlian</p>
                    <h1 class="display-5 mb-4">{{ $jurusan['nama'] }}</h1>
                    <p class="lead mb-4">{{ $jurusan['deskripsi'] }}</p>

                    <div class="bg-white rounded-3 shadow-sm p-4">
                        <h2 class="h4 mb-3">Kompetensi yang dipelajari</h2>
                        <ul class="list-unstyled mb-0">
                            @foreach ($jurusan['kompetensi'] as $kompetensi)
                                <li class="d-flex align-items-start mb-3">
                                    <i class="fa fa-check text-primary me-3 mt-1"></i>
                                    <span>{{ $kompetensi }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('index') }}#projects" class="btn btn-primary px-4 py-3">
                    Lihat Jurusan Lain
                </a>
            </div>
        </div>
    </section>
@endsection
