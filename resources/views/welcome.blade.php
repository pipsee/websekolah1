@extends('layouts.frontend.main')
@section('konten')
    <!-- Carousel Start -->
    <div id="home" class="container-fluid px-0 mb-5">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel"
            data-bs-interval="6500" data-bs-pause="hover" data-bs-touch="true">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="{{ asset('frontend/img/SMK1.jpeg') }}"
                        alt="Lingkungan SMK Negeri 1 Lubuk Sikaping">

                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10 text-start">
                                    <p class="hero-eyebrow">WELCOME TO</p>
                                    <div class="carousel-title-group">
                                        <img class="carousel-school-logo"
                                            src="{{ asset('frontend/img/LOGO.jpg') }}"
                                            alt="Logo SMK Negeri 1 Lubuk Sikaping">
                                        <h1 class="display-1 hero-title">
                                            SMK NEGERI 1 <span class="hero-title-accent">LUBUK SIKAPING</span>
                                        </h1>
                                    </div>
                                    <div class="hero-actions">
                                        <a href="{{ route('index') }}#about"
                                            class="btn btn-primary hero-button hero-button-primary">Explore More</a>
                                        @guest
                                            @if (Route::has('login'))
                                                <a href="{{ route('login') }}"
                                                    class="btn btn-light hero-button hero-button-secondary">
                                                    <i class="fa fa-user me-2" aria-hidden="true"></i>Login
                                                </a>
                                            @endif
                                        @else
                                            <a href="{{ route('home') }}"
                                                class="btn btn-light hero-button hero-button-secondary">Dashboard</a>
                                        @endguest
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="{{ asset('frontend/img/RPL.jpeg') }}"
                        alt="Kegiatan pembelajaran Rekayasa Perangkat Lunak">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10 text-start">
                                    <p class="hero-eyebrow">18 years of Excellence</p>
                                    <div class="carousel-title-group">
                                        <img class="carousel-school-logo"
                                            src="{{ asset('frontend/img/LOGORPL.jpeg') }}"
                                            alt="Logo RPL SMKN 1 Lubuk Sikaping">
                                        <h1 class="display-1 hero-title">
                                            <span class="hero-title-accent">RPL</span> SMK NEGERI 1 LUBUK SIKAPING
                                        </h1>
                                    </div>
                                    <div class="hero-actions">
                                        <a href="{{ route('rpl') }}#about"
                                            class="btn btn-primary hero-button hero-button-primary">Explore More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0"
                    class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev" aria-label="Previous slide">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next" aria-label="Next slide">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->


    
<!-- About Start -->
<div id="about" class="container-xxl py-5">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Foto Kepala Sekolah -->
            <div class="col-lg-5 text-center">
                <div class="about-image-frame mx-auto wow fadeInUp"
                     data-wow-delay="0.1s">

                    <img src="{{ asset('frontend/img/kepsek2.png') }}"
                         alt="Kepala SMKN 1 Lubuk Sikaping"
                         class="img-fluid about-image">

                    <div class="about-image-decoration"></div>
                </div>
            </div>

            <!-- Informasi Sekolah -->
            <div class="col-lg-7 wow fadeInUp"
                 data-wow-delay="0.3s">

                <p class="fw-semibold text-uppercase text-primary mb-2">
                    Tentang Kami
                </p>

                <h1 class="display-6 fw-bold mb-4">
                    Dipimpin Pemimpin Hebat,
                    <span class="text-primary">Membangun Generasi Berkualitas</span>
                </h1>

                <p class="text-muted mb-4 about-description">
                    SMKN 1 Lubuk Sikaping merupakan lembaga pendidikan
                    kejuruan yang terus berkomitmen mencetak generasi muda
                    yang kompeten, berkarakter, dan siap menghadapi dunia
                    kerja. Dengan kepemimpinan yang visioner, dedikasi
                    tenaga pendidik, serta semangat untuk terus berkembang,
                    sekolah ini senantiasa berupaya memberikan pendidikan
                    terbaik bagi para peserta didik.
                </p>

                <!-- Tahun Pengabdian dan Keunggulan -->
                <div class="d-flex align-items-center about-highlight mb-4">

                    <div class="about-years text-center">
                        <h2 class="display-4 fw-bold text-white mb-0">56</h2>
                        <p class="text-white mb-0 fw-semibold">
                            Tahun Pengabdian
                        </p>
                    </div>

                    <div class="about-points ms-4">
                        <p><i class="fa fa-check-circle text-primary me-2"></i>Kepemimpinan yang visioner</p>
                        <p><i class="fa fa-check-circle text-primary me-2"></i>Tenaga pendidik profesional</p>
                        <p><i class="fa fa-check-circle text-primary me-2"></i>Pendidikan berbasis kompetensi</p>
                        <p><i class="fa fa-check-circle text-primary me-2"></i>Pengembangan karakter siswa</p>
                        <p class="mb-0"><i class="fa fa-check-circle text-primary me-2"></i>Berorientasi pada masa depan</p>
                    </div>

                </div>

                <!-- Informasi Tambahan -->
                <div class="row g-3 pt-2">

                    <div class="col-sm-6">
                        <div class="about-info-card d-flex align-items-center p-3 rounded-3">
                            <div class="about-info-icon">
                                <i class="fa fa-graduation-cap"></i>
                            </div>
                            <div class="ms-3">
                                <p class="mb-1 text-muted">Komitmen</p>
                                <h6 class="mb-0 fw-bold">
                                    Pendidikan Berkualitas
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="about-info-card d-flex align-items-center p-3 rounded-3">
                            <div class="about-info-icon">
                                <i class="fa fa-award"></i>
                            </div>
                            <div class="ms-3">
                                <p class="mb-1 text-muted">Pengalaman</p>
                                <h6 class="mb-0 fw-bold">
                                    56 Tahun Berkarya
                                </h6>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
<!-- About End -->



    <!-- Facts Start -->
    <section class="container-fluid school-facts my-5" aria-label="Statistik sekolah">
        <div class="container">
            <div class="row g-3 g-lg-4">
                <div class="col-6 col-lg-3 school-facts-item">
                    <article class="school-facts-card">
                        <span class="school-facts-icon" aria-hidden="true">
                            <i class="fa fa-certificate"></i>
                        </span>
                        <h2 class="school-facts-value" data-count="56" aria-label="56 tahun">56</h2>
                        <p class="school-facts-label">Tahun Pengalaman</p>
                    </article>
                </div>
                <div class="col-6 col-lg-3 school-facts-item">
                    <article class="school-facts-card">
                        <span class="school-facts-icon" aria-hidden="true">
                            <i class="fa fa-users-cog"></i>
                        </span>
                        <h2 class="school-facts-value" data-count="126" aria-label="126 tenaga kependidikan">126</h2>
                        <p class="school-facts-label">Tenaga Kependidikan</p>
                    </article>
                </div>
                <div class="col-6 col-lg-3 school-facts-item">
                    <article class="school-facts-card">
                        <span class="school-facts-icon" aria-hidden="true">
                            <i class="fa fa-users"></i>
                        </span>
                        <h2 class="school-facts-value" data-count="1374" aria-label="1374 siswa-siswi">1374</h2>
                        <p class="school-facts-label">Siswa-Siswi</p>
                    </article>
                </div>
                <div class="col-6 col-lg-3 school-facts-item">
                    <article class="school-facts-card">
                        <span class="school-facts-icon" aria-hidden="true">
                            <i class="fa fa-check-double"></i>
                        </span>
                        <h2 class="school-facts-value" data-count="1839" aria-label="1839 projects done">1839</h2>
                        <p class="school-facts-label">Projects Done</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <!-- Facts End -->


    <!-- Features Start -->
    <section id="features" class="container-xxl py-5 school-updates-section">
        <div class="container">
            <div class="row g-4 g-xl-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="school-video-card">
                        <div class="school-video-card-header">
                            <span class="school-video-label">
                                <i class="fa fa-play-circle" aria-hidden="true"></i>
                                Video Profil Sekolah
                            </span>
                            <span class="school-video-tag">SMKN 1 Lubuk Sikaping</span>
                        </div>
                        <div class="school-video-frame">
                            <video id="schoolIntroVideo" class="school-intro-video"
                                poster="{{ asset('frontend/img/SMK1.jpeg') }}"
                                aria-label="Video profil SMK Negeri 1 Lubuk Sikaping"
                                controls preload="metadata" playsinline>
                                <source src="{{ asset('frontend/vidio/vidio-smk.mp4') }}" type="video/mp4">
                                Browser Anda tidak mendukung pemutaran video.
                            </video>
                            <div class="school-video-intro" id="schoolVideoIntro" hidden>
                                <button type="button" class="btn-play school-video-intro-button"
                                    aria-controls="schoolIntroVideo" aria-label="Putar video sekolah">
                                    <span></span>
                                </button>
                                <span class="school-video-intro-label">Putar video</span>
                                <span class="school-video-error" role="alert" hidden></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.25s">
                    <div class="school-updates-content">
                        <p class="school-updates-eyebrow">APA YANG BARU?</p>
                        <h2 class="school-updates-title">Pembaruan Fasilitas dan Gedung Sekolah</h2>
                        <span class="school-updates-accent" aria-hidden="true"></span>
                        <p class="school-updates-description">
                            SMKN 1 Lubuk Sikaping terus melakukan peningkatan kualitas
                            sarana dan prasarana sekolah melalui renovasi sejumlah gedung.
                            Pembaruan ini bertujuan menciptakan lingkungan belajar yang
                            lebih nyaman, aman, bersih, dan mendukung kegiatan belajar
                            mengajar bagi seluruh warga sekolah.
                        </p>

                        <div class="row g-3 school-facility-list">
                            <div class="col-sm-6">
                                <article class="school-facility-item">
                                    <span class="school-facility-icon" aria-hidden="true">
                                        <i class="fa fa-building"></i>
                                    </span>
                                    <h3>Renovasi Gedung B</h3>
                                    <p>
                                        Pembaruan fasilitas dan kondisi bangunan untuk
                                        meningkatkan kenyamanan serta mendukung aktivitas
                                        pembelajaran siswa.
                                    </p>
                                </article>
                            </div>
                            <div class="col-sm-6">
                                <article class="school-facility-item">
                                    <span class="school-facility-icon" aria-hidden="true">
                                        <i class="fa fa-building"></i>
                                    </span>
                                    <h3>Renovasi Gedung C dan C1</h3>
                                    <p>
                                        Peningkatan kualitas bangunan Gedung C dan C1
                                        sebagai bagian dari upaya mewujudkan fasilitas
                                        sekolah yang lebih layak dan nyaman.
                                    </p>
                                </article>
                            </div>
                            <div class="col-sm-6">
                                <article class="school-facility-item">
                                    <span class="school-facility-icon" aria-hidden="true">
                                        <i class="fa fa-building"></i>
                                    </span>
                                    <h3>Renovasi Gedung D</h3>
                                    <p>
                                        Pembenahan gedung untuk menunjang kelancaran
                                        kegiatan sekolah serta meningkatkan kualitas
                                        lingkungan belajar.
                                    </p>
                                </article>
                            </div>
                            <div class="col-sm-6">
                                <article class="school-facility-item">
                                    <span class="school-facility-icon" aria-hidden="true">
                                        <i class="fa fa-building"></i>
                                    </span>
                                    <h3>Renovasi Gedung E</h3>
                                    <p>
                                        Pembaruan sarana dan prasarana gedung sebagai
                                        bentuk komitmen sekolah dalam menyediakan
                                        fasilitas pendidikan yang lebih baik.
                                    </p>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Features End -->


    <!-- Service Start -->
    <div id="services" class="container-xxl py-4 school-gallery-section">
        <div class="container">
            <div class="text-center mx-auto pb-3 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="fw-medium text-uppercase text-primary mb-2">Dokumentasi Kegiatan</p>
                <h1 class="display-6 mb-0">Galeri Sekolah</h1>
            </div>
            <div class="row g-4">
                @forelse ($galeris as $galeri)
                    @php($fotoSampul = $galeri->details->first())
                    <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="{{ $loop->index * 0.1 + 0.1 }}s">
                        <article class="gallery-preview-card h-100">
                            <a class="gallery-preview-image-link"
                                href="{{ route('galeri.show', $galeri->slug) }}"
                                aria-label="Lihat galeri {{ $galeri->judul }}">
                                @if ($fotoSampul)
                                    <img class="gallery-preview-image"
                                        src="{{ app(\App\Support\PublicFileStorage::class)->url($fotoSampul->foto) }}"
                                        alt="Dokumentasi {{ $galeri->judul }}" loading="lazy">
                                @else
                                    <div class="gallery-preview-placeholder" role="img"
                                        aria-label="Foto galeri {{ $galeri->judul }} belum tersedia">
                                        <i class="fa fa-images" aria-hidden="true"></i>
                                    </div>
                                @endif
                            </a>
                            <div class="gallery-preview-body">
                                <p class="gallery-preview-count">
                                    <i class="fa fa-images me-1" aria-hidden="true"></i>
                                    {{ $galeri->details->count() }} foto
                                </p>
                                <h2 class="h5 gallery-preview-title">{{ $galeri->judul }}</h2>
                                <p class="gallery-preview-description">
                                    {{ \Illuminate\Support\Str::limit($galeri->deskripsi ?: 'Dokumentasi kegiatan '.$galeri->judul.'.', 100) }}
                                </p>
                                <a class="gallery-preview-link" href="{{ route('galeri.show', $galeri->slug) }}">
                                    Lihat galeri <i class="fa fa-arrow-right ms-1" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center mb-0" role="status">
                            Belum ada dokumentasi galeri. Foto kegiatan akan tampil di sini setelah admin menambahkannya.
                        </div>
                    </div>
                @endforelse
            </div>
            @if ($galeris->isNotEmpty())
                <div class="text-center mt-4 pt-1">
                    <a href="{{ route('galeri.index') }}" class="btn btn-primary px-4 py-2">
                        <i class="fa fa-images me-2" aria-hidden="true"></i>Lihat Semua Galeri
                    </a>
                </div>
            @endif
        </div>
    </div>
    <!-- Service End -->


    <!-- Project Start -->
    <div id="projects" class="container-fluid bg-dark py-4 my-4 px-0">
        <div class="text-center mx-auto mt-3 program-heading" style="max-width: 600px;">
            <p class="fw-medium text-uppercase text-primary mb-2 program-reveal program-kicker">Program Keahlian</p>
            <h1 class="display-6 text-white mb-4 program-reveal program-title">Jurusan di SMK Negeri 1 Lubuk Sikaping</h1>
        </div>
        <div class="owl-carousel project-carousel program-carousel program-reveal program-carousel-reveal"
            role="region" aria-label="Carousel program keahlian">
            <a class="project-item program-card text-decoration-none" href="{{ route('jurusan.show', 'akuntansi') }}">
                <img class="img-fluid w-100 program-image"
                    src="{{ asset('frontend/img/AKUTANSI.jpg') }}"
                    alt="Jurusan Akuntansi">
                <div class="project-title">
                    <h5 class="text-white mb-0">Akuntansi</h5>
                </div>
            </a>
            <a class="project-item program-card text-decoration-none" href="{{ route('jurusan.show', 'mplb') }}">
                <img class="img-fluid w-100 program-image"
                    src="{{ asset('frontend/img/MPLB.jpg') }}"
                    alt="Jurusan Manajemen Perkantoran">
                <div class="project-title">
                    <h5 class="text-white mb-0">MPLB (Manajemen Perkantoran)</h5>
                </div>
            </a>
            <a class="project-item program-card text-decoration-none" href="{{ route('jurusan.show', 'pemasaran') }}">
                <img class="img-fluid w-100 program-image"
                    src="{{ asset('frontend/img/PM.jpg') }}"
                    alt="Jurusan Pemasaran">
                <div class="project-title">
                    <h5 class="text-white mb-0">PM (Pemasaran)</h5>
                </div>
            </a>
            <a class="project-item program-card text-decoration-none" href="{{ route('jurusan.show', 'dpb') }}">
                <img class="img-fluid w-100 program-image"
                    src="{{ asset('frontend/img/DPB.jpg') }}"
                    alt="Jurusan Desain Pemodelan Busana">
                <div class="project-title">
                    <h5 class="text-white mb-0">DPB (Desain Pemodelan Busana)</h5>
                </div>
            </a>
            <a class="project-item program-card text-decoration-none" href="{{ route('jurusan.show', 'rpl') }}">
                <img class="img-fluid w-100 program-image"
                    src="{{ asset('frontend/img/RPL.jpg') }}"
                    alt="Jurusan Rekayasa Perangkat Lunak">
                <div class="project-title">
                    <h5 class="text-white mb-0">RPL (Rekayasa Perangkat Lunak)</h5>
                </div>
            </a>
            <a class="project-item program-card text-decoration-none" href="{{ route('jurusan.show', 'dpib') }}">
                <img class="img-fluid w-100 program-image"
                    src="{{ asset('frontend/img/DPIB.jpg') }}"
                    alt="Jurusan Desain Pemodelan Informasi Bangunan">
                <div class="project-title">
                    <h5 class="text-white mb-0">DPIB (Desain Pemodelan Informasi Bangunan)</h5>
                </div>
            </a>
            <a class="project-item program-card text-decoration-none" href="{{ route('jurusan.show', 'kuliner') }}">
                <img class="img-fluid w-100 program-image"
                    src="{{ asset('frontend/img/KULINER.jpg') }}"
                    alt="Jurusan Kuliner">
                <div class="project-title">
                    <h5 class="text-white mb-0">Kuliner</h5>
                </div>
            </a>
            <a class="project-item program-card text-decoration-none" href="{{ route('jurusan.show', 'perhotelan') }}">
                <img class="img-fluid w-100 program-image"
                    src="{{ asset('frontend/img/PERHOTELAN.jpg') }}"
                    alt="Jurusan Perhotelan">
                <div class="project-title">
                    <h5 class="text-white mb-0">Perhotelan</h5>
                </div>
            </a>
        </div>
    </div>

     <!-- Project End -->


    <!-- Organizations Start -->
    <div id="organizations" class="container-xxl py-5 bg-light">
        <div class="container">
            <div class="row align-items-center g-4 mb-5">
                <div class="col-lg-5">
                    <p class="fw-medium text-uppercase text-primary mb-2 organization-reveal organization-kicker">Kegiatan Siswa</p>
                    <h1 class="display-5 mb-3 organization-reveal organization-title">Organisasi di SMK</h1>
                    <p class="mb-0 organization-reveal organization-description">Wadah bagi siswa untuk mengembangkan kepemimpinan, kedisiplinan, kepedulian, dan kerja sama.</p>
                </div>
                <div class="col-lg-7 organization-banner-frame organization-reveal">
                    <img class="organization-banner w-100"
                        src="{{ asset('frontend/img/SMK1.jpeg') }}"
                        alt="Kegiatan upacara bersama siswa SMK Negeri 1 Lubuk Sikaping">
                </div>
            </div>
            <div class="row g-4">
                @foreach ($organisasi as $slug => $data)
                    <div class="col-lg-4 col-md-6 organization-reveal organization-card-reveal">
                        <a href="{{ route('organisasi.gallery', $slug) }}"
                            class="organization-card h-100 p-4 bg-white rounded-3 shadow-sm"
                            aria-label="Lihat dokumentasi {{ $data['nama'] }}">
                            <span class="organization-icon mb-4">
                                <i class="fa {{ $data['ikon'] }}"></i>
                            </span>
                            <span class="h4 d-block mb-3" role="heading" aria-level="2">{{ $data['nama'] }}</span>
                            <span class="d-block mb-0">{{ $data['deskripsi'] }}</span>
                            <span class="organization-documentation-hint">Lihat Dokumentasi <i class="fa fa-arrow-right ms-1"></i></span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Organizations End -->

    <!-- Testimonial Start -->
    <div id="testimonials" class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="fw-medium text-uppercase text-primary mb-2">Testimonial</p>
                <h1 class="display-5 mb-5">What Our Clients Say!</h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                <div class="testimonial-item text-center">
                    <div class="testimonial-img position-relative">
                        <img class="img-fluid rounded-circle mx-auto mb-5" src="{{ asset('frontend/img/testimonial-1.jpg') }}">
                        <div class="btn-square bg-primary rounded-circle">
                            <i class="fa fa-quote-left text-white"></i>
                        </div>
                    </div>
                    <div class="testimonial-text text-center rounded p-4">
                        <p>Clita clita tempor justo dolor ipsum amet kasd amet duo justo duo duo labore sed sed. Magna
                            ut diam sit et amet stet eos sed clita erat magna elitr erat sit sit erat at rebum justo sea
                            clita.</p>
                        <h5 class="mb-1">Client Name</h5>
                        <span class="fst-italic">Profession</span>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <div class="testimonial-img position-relative">
                        <img class="img-fluid rounded-circle mx-auto mb-5" src="{{ asset('frontend/img/testimonial-2.jpg') }}">
                        <div class="btn-square bg-primary rounded-circle">
                            <i class="fa fa-quote-left text-white"></i>
                        </div>
                    </div>
                    <div class="testimonial-text text-center rounded p-4">
                        <p>Clita clita tempor justo dolor ipsum amet kasd amet duo justo duo duo labore sed sed. Magna
                            ut diam sit et amet stet eos sed clita erat magna elitr erat sit sit erat at rebum justo sea
                            clita.</p>
                        <h5 class="mb-1">Client Name</h5>
                        <span class="fst-italic">Profession</span>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <div class="testimonial-img position-relative">
                        <img class="img-fluid rounded-circle mx-auto mb-5" src="{{ asset('frontend/img/testimonial-3.jpg') }}">
                        <div class="btn-square bg-primary rounded-circle">
                            <i class="fa fa-quote-left text-white"></i>
                        </div>
                    </div>
                    <div class="testimonial-text text-center rounded p-4">
                        <p>Clita clita tempor justo dolor ipsum amet kasd amet duo justo duo duo labore sed sed. Magna
                            ut diam sit et amet stet eos sed clita erat magna elitr erat sit sit erat at rebum justo sea
                            clita.</p>
                        <h5 class="mb-1">Client Name</h5>
                        <span class="fst-italic">Profession</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
   
@endsection
