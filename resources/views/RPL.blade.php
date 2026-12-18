@extends('layouts.frontend.main')
@section('konten')
  <!-- Carousel Start -->
    <div id="home" class="container-fluid px-0 mb-5">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="{{ asset('frontend/img/SMK1.jpeg') }}" alt="Ilustrasi berita global">
                    
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10 text-start">
                                    <p class="fs-5 fw-medium text-primary text-uppercase animated slideInRight">WELCOME TO </p>
                                    <div class="carousel-title-group">
                                        <img class="carousel-school-logo"
                                            src="{{ asset('frontend/img/LOGO.jpg') }}"
                                            alt="Logo SMK Negeri 1 Lubuk Sikaping">
                                        <h1 class="display-1 text-white mb-0 animated slideInRight">
                                            SMK NEGERI 1 LUBUK SIKAPING
                                        </h1>
                                    </div>
                                   <a href="{{ route('index') }}#about" class="btn btn-primary btn-effect py-3 px-5 animated slideInRight">Explore More</a>
                                    @guest
                                        @if (Route::has('login'))
                                            <a href="{{ route('login') }}" class="btn btn-light btn-effect py-3 px-5 ms-2 animated slideInRight">
                                                <i class="fa fa-user me-2"></i>Login
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('home') }}" class="btn btn-light btn-effect py-3 px-5 ms-2 animated slideInRight">
                                            Dashboard
                                        </a>
                                    @endguest
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="{{ asset('frontend/img/RPL.jpeg') }}" alt="Presenter berita di studio">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10 text-start">
                                    <p class="fs-5 fw-medium text-primary text-uppercase animated slideInRight">18 years of Excellence</p>
                                    <div class="carousel-title-group">
                                        <img class="carousel-school-logo"
                                            src="{{ asset('frontend/img/LOGORPL.jpeg') }}"
                                            alt="Logo RPL SMKN 1 Lubuk Sikaping">
                                        <h1 class="display-1 text-white mb-0 animated slideInRight">
                                            RPL SMK NEGERI 1 LUBUK SIKAPING
                                        </h1>
                                    </div>
                                    <a href="{{ route('rpl') }}#about" class="btn btn-primary btn-effect py-3 px-5 animated slideInRight">Explore More</a>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->
     

<!-- About Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">

            <!-- Gambar Jurusan -->
            <div class="col-lg-6">
                <div class="row gx-3 h-100">
                    <div class="col-6 align-self-start wow fadeInUp"
                        data-wow-delay="0.1s">
                        <img class="img-fluid w-100 rounded"
                            src="{{ asset('frontend/img/coding2.jpg') }}"
                            alt="Kegiatan Praktik RPL"
                            style="aspect-ratio: 3 / 4; object-fit: contain;">
                    </div>

                    <div class="col-6 align-self-end wow fadeInDown"
                        data-wow-delay="0.1s">
                        <img class="img-fluid w-100 rounded"
                            src="{{ asset('frontend/img/coding1.jpg') }}"
                            alt="Pembelajaran Pemrograman RPL"
                            style="aspect-ratio: 3 / 4; object-fit: cover;">
                    </div>
                </div>
            </div>

            <!-- Deskripsi Jurusan -->
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">

                <p class="fw-medium text-uppercase text-primary mb-2">
                    PROFIL JURUSAN
                </p>

                <h1 class="display-5 mb-4">
                    Menciptakan Generasi Digital yang Kreatif dan Inovatif
                </h1>

                <p class="mb-4">
                    Rekayasa Perangkat Lunak (RPL) merupakan jurusan
                    yang berfokus pada pengembangan teknologi informasi,
                    khususnya dalam bidang pemrograman dan pembuatan
                    perangkat lunak. Di SMKN 1 Lubuk Sikaping, siswa
                    dibekali pengetahuan dan keterampilan untuk merancang,
                    membangun, serta mengembangkan aplikasi dan website
                    sesuai dengan kebutuhan perkembangan teknologi.
                </p>

                <!-- Kompetensi RPL -->
                <div class="d-flex align-items-center mb-4">

                    <div class="flex-shrink-0 bg-primary p-4">
                        <h1 class="display-2 text-white">RPL</h1>
                        <h5 class="text-white">Digital</h5>
                        <h5 class="text-white">Innovation</h5>
                    </div>

                    <div class="ms-4">
                        <p>
                            <i class="fa fa-check text-primary me-2"></i>
                            Pemrograman Web dan Aplikasi
                        </p>

                        <p>
                            <i class="fa fa-check text-primary me-2"></i>
                            Desain UI/UX
                        </p>

                        <p>
                            <i class="fa fa-check text-primary me-2"></i>
                            Pengelolaan Database
                        </p>

                        <p>
                            <i class="fa fa-check text-primary me-2"></i>
                            Pengembangan Software
                        </p>

                        <p class="mb-0">
                            <i class="fa fa-check text-primary me-2"></i>
                            Pemecahan Masalah Teknologi
                        </p>
                    </div>

                </div>

                <!-- Keunggulan Jurusan -->
                <div class="row pt-2">

                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                <i class="fa fa-code text-white"></i>
                            </div>

                            <div class="ms-3">
                                <p class="mb-2">Fokus Pembelajaran</p>
                                <h5 class="mb-0">Coding & Programming</h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                <i class="fa fa-laptop-code text-white"></i>
                            </div>

                            <div class="ms-3">
                                <p class="mb-2">Bidang Keahlian</p>
                                <h5 class="mb-0">Software Development</h5>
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
    <div class="container-fluid facts my-5 p-5">
        <div class="row g-5">
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.1s">
                <div class="text-center border p-5">
                    <i class="fa fa-certificate fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">56</h1>
                    <span class="fs-5 fw-semi-bold text-white">Years Experience</span>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.3s">
                <div class="text-center border p-5">
                    <i class="fa fa-users-cog fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">126</h1>
                    <span class="fs-5 fw-semi-bold text-white">Tenaga Kependidikan</span>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.5s">
                <div class="text-center border p-5">
                    <i class="fa fa-users fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">1374</h1>
                    <span class="fs-5 fw-semi-bold text-white">Siswa-Siswi</span>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.7s">
                <div class="text-center border p-5">
                    <i class="fa fa-check-double fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">1839</h1>
                    <span class="fs-5 fw-semi-bold text-white">Projects Done</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- Features Start -->
    <div id="features" class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="p-3 bg-primary rounded-3 shadow">
                        <div class="school-video-frame position-relative">
                            <video id="schoolIntroVideo"
                                class="d-block w-100 rounded-3 border border-3 border-white"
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
                <script>
                    (function () {
                        const video = document.getElementById('schoolIntroVideo');
                        const intro = document.getElementById('schoolVideoIntro');
                        const errorMessage = intro.querySelector('.school-video-error');

                        video.addEventListener('playing', function () {
                            intro.classList.add('is-dismissed');
                            errorMessage.hidden = true;
                        });

                        video.addEventListener('ended', function () {
                            intro.classList.remove('is-dismissed');
                        });

                        intro.querySelector('button').addEventListener('click', function () {
                            const playRequest = video.play();

                            if (playRequest && typeof playRequest.catch === 'function') {
                                playRequest.catch(function (error) {
                                    console.error('Video sekolah gagal diputar.', error);
                                    errorMessage.textContent = 'Video belum bisa diputar. Silakan coba kembali.';
                                    errorMessage.hidden = false;
                                });
                            }
                        });

                        intro.hidden = false;
                    })();
                </script>
           
<div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
    <p class="fw-medium text-uppercase text-primary mb-2">
        APA YANG BARU?
    </p>

    <h1 class="display-5 mb-4">
        Pembaruan Fasilitas dan Gedung Sekolah
    </h1>

    <p class="mb-4">
        SMKN 1 Lubuk Sikaping terus melakukan peningkatan kualitas
        sarana dan prasarana sekolah melalui renovasi sejumlah gedung.
        Pembaruan ini bertujuan menciptakan lingkungan belajar yang
        lebih nyaman, aman, bersih, dan mendukung kegiatan belajar
        mengajar bagi seluruh warga sekolah.
    </p>

    <div class="row gy-4">

        <div class="col-12">
            <div class="d-flex">
                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                    <i class="fa fa-building text-white"></i>
                </div>
                <div class="ms-4">
                    <h4>Renovasi Gedung B</h4>
                    <span>
                        Pembaruan fasilitas dan kondisi bangunan untuk
                        meningkatkan kenyamanan serta mendukung aktivitas
                        pembelajaran siswa.
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="d-flex">
                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                    <i class="fa fa-building text-white"></i>
                </div>
                <div class="ms-4">
                    <h4>Renovasi Gedung C dan C1</h4>
                    <span>
                        Peningkatan kualitas bangunan Gedung C dan C1
                        sebagai bagian dari upaya mewujudkan fasilitas
                        sekolah yang lebih layak dan nyaman.
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="d-flex">
                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                    <i class="fa fa-building text-white"></i>
                </div>
                <div class="ms-4">
                    <h4>Renovasi Gedung D</h4>
                    <span>
                        Pembenahan gedung untuk menunjang kelancaran
                        kegiatan sekolah serta meningkatkan kualitas
                        lingkungan belajar.
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="d-flex">
                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                    <i class="fa fa-building text-white"></i>
                </div>
                <div class="ms-4">
                    <h4>Renovasi Gedung E</h4>
                    <span>
                        Pembaruan sarana dan prasarana gedung sebagai
                        bentuk komitmen sekolah dalam menyediakan
                        fasilitas pendidikan yang lebih baik.
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->


    <!-- Facts Start -->
    <div class="container-fluid facts my-5 p-5">
        <div class="row g-5">
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.1s">
                <div class="text-center border p-5">
                    <i class="fa fa-certificate fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">56</h1>
                    <span class="fs-5 fw-semi-bold text-white">Years Experience</span>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.3s">
                <div class="text-center border p-5">
                    <i class="fa fa-users-cog fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">126</h1>
                    <span class="fs-5 fw-semi-bold text-white">Tenaga Kependidikan</span>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.5s">
                <div class="text-center border p-5">
                    <i class="fa fa-users fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">1374</h1>
                    <span class="fs-5 fw-semi-bold text-white">Siswa-Siswi</span>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.7s">
                <div class="text-center border p-5">
                    <i class="fa fa-check-double fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">1839</h1>
                    <span class="fs-5 fw-semi-bold text-white">Projects Done</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->


    


     <!-- Service Start -->
    <div id="services" class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto pb-4 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="fw-medium text-uppercase text-primary mb-2">Our Services</p>
                <h1 class="display-5 mb-4">We Provide Best Industrial Services</h1>
            </div>
            <div class="row gy-5 gx-4">
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item">
                        <img class="img-fluid" src="{{ asset('frontend/img/service-1.jpg') }}" alt="">
                        <div class="service-img">
                            <img class="img-fluid" src="{{ asset('frontend/img/service-1.jpg') }}" alt="">
                        </div>
                        <div class="service-detail">
                            <div class="service-title">
                                <hr class="w-25">
                                <h3 class="mb-0">Civil & Gas Engineering</h3>
                                <hr class="w-25">
                            </div>
                            <div class="service-text">
                                <p class="text-white mb-0">Erat ipsum justo amet duo et elitr dolor, est duo duo eos
                                    lorem sed diam stet diam sed stet.</p>
                            </div>
                        </div>
                        <a class="btn btn-light btn-effect" href="">Read More</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item">
                        <img class="img-fluid" src="{{ asset('frontend/img/service-2.jpg') }}" alt="">
                        <div class="service-img">
                            <img class="img-fluid" src="{{ asset('frontend/img/service-2.jpg') }}" alt="">
                        </div>
                        <div class="service-detail">
                            <div class="service-title">
                                <hr class="w-25">
                                <h3 class="mb-0">Power & Energy Engineering</h3>
                                <hr class="w-25">
                            </div>
                            <div class="service-text">
                                <p class="text-white mb-0">Erat ipsum justo amet duo et elitr dolor, est duo duo eos
                                    lorem sed diam stet diam sed stet.</p>
                            </div>
                        </div>
                        <a class="btn btn-light btn-effect" href="">Read More</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item">
                        <img class="img-fluid" src="{{ asset('frontend/img/service-3.jpg') }}" alt="">
                        <div class="service-img">
                            <img class="img-fluid" src="{{ asset('frontend/img/service-3.jpg') }}" alt="">
                        </div>
                        <div class="service-detail">
                            <div class="service-title">
                                <hr class="w-25">
                                <h3 class="mb-0">Plumbing & Water Treatment</h3>
                                <hr class="w-25">
                            </div>
                            <div class="service-text">
                                <p class="text-white mb-0">Erat ipsum justo amet duo et elitr dolor, est duo duo eos
                                    lorem sed diam stet diam sed stet.</p>
                            </div>
                        </div>
                        <a class="btn btn-light btn-effect" href="">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- Project Start -->
    <div id="projects" class="container-fluid bg-dark pt-5 my-5 px-0">
        <div class="text-center mx-auto mt-5 wow fadeIn" data-wow-delay="0.1s" style="max-width: 600px;">
            <p class="fw-medium text-uppercase text-primary mb-2">Our Projects</p>
            <h1 class="display-5 text-white mb-5">See What We Have Completed Recently</h1>
        </div>
        <div class="owl-carousel project-carousel wow fadeIn" data-wow-delay="0.1s">
            <a class="project-item" href="">
                <img class="img-fluid" src="{{ asset('frontend/img/project-1.jpg') }}" alt="">
                <div class="project-title">
                    <h5 class="text-primary mb-0">Auto Engineering</h5>
                </div>
            </a>
            <a class="project-item" href="">
                <img class="img-fluid" src="{{ asset('frontend/img/project-2.jpg') }}" alt="">
                <div class="project-title">
                    <h5 class="text-primary mb-0">Civil Engineering</h5>
                </div>
            </a>
            <a class="project-item" href="">
                <img class="img-fluid" src="{{ asset('frontend/img/project-3.jpg') }}" alt="">
                <div class="project-title">
                    <h5 class="text-primary mb-0">Gas Engineering</h5>
                </div>
            </a>
            <a class="project-item" href="">
                <img class="img-fluid" src="{{ asset('frontend/img/project-4.jpg') }}" alt="">
                <div class="project-title">
                    <h5 class="text-primary mb-0">Power Engineering</h5>
                </div>
            </a>
            <a class="project-item" href="">
                <img class="img-fluid" src="{{ asset('frontend/img/project-5.jpg') }}" alt="">
                <div class="project-title">
                    <h5 class="text-primary mb-0">Energy Engineering</h5>
                </div>
            </a>
            <a class="project-item" href="">
                <img class="img-fluid" src="{{ asset('frontend/img/project-6.jpg') }}" alt="">
                <div class="project-title">
                    <h5 class="text-primary mb-0">Water Engineering</h5>
                </div>
            </a>
        </div>
    </div>
    <!-- Project End -->
@endsection
