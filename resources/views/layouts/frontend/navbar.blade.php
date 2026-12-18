<nav class="navbar navbar-expand-lg sticky-top school-navbar">
    <div class="container-fluid school-navbar-inner">
        <a href="{{ route('index') }}#home" class="navbar-brand school-navbar-brand">
            <span class="school-brand-icon" aria-hidden="true">
                <i class="fa fa-graduation-cap"></i>
            </span>
            <span class="school-brand-copy">
                <strong>SMK <span>NEGERI 1</span></strong>
                <small>Lubuk Sikaping</small>
            </span>
        </a>

        <button type="button" class="navbar-toggler school-navbar-toggler" data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto school-navbar-nav">
                <a href="{{ route('index') }}#home"
                    class="nav-item nav-link {{ request()->routeIs('index') ? 'active' : '' }}"
                    @if (request()->routeIs('index')) aria-current="page" @endif>Home</a>
                <a href="{{ route('index') }}#about" class="nav-item nav-link">About</a>
                <a href="{{ route('index') }}#services" class="nav-item nav-link">Services</a>
                <a href="{{ route('index') }}#projects" class="nav-item nav-link">Projects</a>
                <a href="{{ route('galeri.index') }}"
                    class="nav-item nav-link {{ request()->routeIs('galeri.*') ? 'active' : '' }}"
                    @if (request()->routeIs('galeri.*')) aria-current="page" @endif>Galeri</a>
                <div class="nav-item dropdown school-navbar-dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">More</a>
                    <div class="dropdown-menu dropdown-menu-end school-dropdown-menu">
                        <a href="{{ route('index') }}#features" class="dropdown-item">Features</a>
                        <a href="{{ route('index') }}#organizations" class="dropdown-item">Organisasi Siswa</a>
                        <a href="{{ route('index') }}#testimonials" class="dropdown-item">Testimonials</a>
                    </div>
                </div>
            </div>

            <div class="school-navbar-actions">
                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn school-auth-button">
                            <i class="fa fa-user me-2" aria-hidden="true"></i>Login
                        </a>
                    @endif
                @else
                    <span class="school-user-name">
                        <i class="fa fa-user-circle me-2" aria-hidden="true"></i>{{ Auth::user()->name }}
                    </span>
                    <a href="{{ route('home') }}" class="btn school-auth-button">
                        <i class="fa fa-th-large me-2" aria-hidden="true"></i>Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>