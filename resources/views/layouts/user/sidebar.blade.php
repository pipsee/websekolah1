<aside class="dashboard-sidebar" id="dashboardSidebar" aria-label="Navigasi pengguna">
    <a href="{{ route('user.home') }}" class="dashboard-sidebar-brand">
        <span class="fa fa-industry"></span>
        <span>
            <strong>Industro</strong>
            <small>User Panel</small>
        </span>
    </a>

    <nav class="dashboard-sidebar-nav">
        <a href="{{ route('user.home') }}"
            class="dashboard-nav-link {{ request()->routeIs('user.home') ? 'active' : '' }}">
            <i class="fa fa-chart-line"></i>Dashboard
        </a>
        <a href="{{ route('user.galeri.index') }}"
            class="dashboard-nav-link {{ request()->routeIs('user.galeri.*') ? 'active' : '' }}">
            <i class="fa fa-images"></i>Galeri
        </a>
        <a href="{{ route('index') }}" class="dashboard-nav-link">
            <i class="fa fa-globe"></i>Lihat Website
        </a>
    </nav>

    <div class="dashboard-sidebar-footer">
        <div class="dashboard-sidebar-user">
            <i class="fa fa-user"></i>
            <span>{{ Auth::user()->name }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dashboard-nav-link dashboard-logout">
                <i class="fa fa-sign-out-alt"></i>Logout
            </button>
        </form>
    </div>
</aside>
