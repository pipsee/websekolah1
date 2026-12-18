<aside class="dashboard-sidebar" id="dashboardSidebar" aria-label="Navigasi admin">
    <a href="{{ route('admin.home') }}" class="dashboard-sidebar-brand">
        <span class="fa fa-industry"></span>
        <span>
            <strong>Industro</strong>
            <small>Admin Panel</small>
        </span>
    </a>

    <nav class="dashboard-sidebar-nav">
        <a href="{{ route('admin.home') }}"
            class="dashboard-nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}">
            <i class="fa fa-chart-line"></i>Dashboard
        </a>
        <a href="{{ route('admin.galeri.index') }}"
            class="dashboard-nav-link {{ request()->routeIs('admin.galeri.index', 'admin.galeri.show', 'admin.galeri.edit') ? 'active' : '' }}">
            <i class="fa fa-images"></i>Galeri
        </a>
        <a href="{{ route('admin.galeri.create') }}"
            class="dashboard-nav-link {{ request()->routeIs('admin.galeri.create') ? 'active' : '' }}">
            <i class="fa fa-plus-circle"></i>Tambah Galeri
        </a>
        <a href="{{ route('admin.organisasi.index') }}"
            class="dashboard-nav-link {{ request()->routeIs('admin.organisasi.*') ? 'active' : '' }}">
            <i class="fa fa-users"></i>Organisasi
        </a>
        <a href="{{ route('admin.guru.index') }}"
            class="dashboard-nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
            <i class="fa fa-chalkboard-teacher"></i>Guru
        </a>
        <a href="{{ route('admin.siswa.index') }}"
            class="dashboard-nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
            <i class="fa fa-user-graduate"></i>Siswa
        </a>
        <a href="{{ route('index') }}" class="dashboard-nav-link">
            <i class="fa fa-globe"></i>Lihat Website
        </a>
    </nav>

    <div class="dashboard-sidebar-footer">
        <div class="dashboard-sidebar-user">
            <i class="fa fa-user-shield"></i>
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
