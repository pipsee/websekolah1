<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Industro') }}</title>
    @include('layouts.frontend.topbar')
    @include('layouts.frontend.css')
    <style>
        .dashboard-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1045;
            display: flex;
            width: 270px;
            flex-direction: column;
            overflow-y: auto;
            padding: 1.5rem 1rem;
            background: #02245B;
            color: #fff;
            transition: transform .2s ease-in-out;
        }

        .dashboard-sidebar-brand {
            display: flex;
            align-items: center;
            gap: .85rem;
            margin: 0 .5rem 2rem;
            color: #fff;
            text-decoration: none;
        }

        .dashboard-sidebar-brand > .fa {
            color: #FF5E14;
            font-size: 1.75rem;
        }

        .dashboard-sidebar-brand strong,
        .dashboard-sidebar-brand small {
            display: block;
        }

        .dashboard-sidebar-brand strong {
            font-size: 1.25rem;
        }

        .dashboard-sidebar-brand small {
            color: #adb5bd;
        }

        .dashboard-sidebar-nav {
            display: grid;
            gap: .35rem;
        }

        .dashboard-nav-link {
            display: flex;
            width: 100%;
            align-items: center;
            gap: .8rem;
            border: 0;
            border-radius: .4rem;
            padding: .8rem .9rem;
            background: transparent;
            color: #d7dce5;
            text-align: left;
            text-decoration: none;
        }

        .dashboard-nav-link > .fa {
            width: 1.2rem;
            text-align: center;
            color: #FF5E14;
        }

        .dashboard-nav-link:hover,
        .dashboard-nav-link.active {
            background: #FF5E14;
            color: #fff;
        }

        .dashboard-nav-link:hover > .fa,
        .dashboard-nav-link.active > .fa {
            color: #fff;
        }

        .dashboard-sidebar-footer {
            display: grid;
            gap: .6rem;
            margin-top: auto;
            padding-top: 1.5rem;
        }

        .dashboard-sidebar-user {
            display: flex;
            align-items: center;
            gap: .8rem;
            overflow-wrap: anywhere;
            padding: .8rem .9rem;
            color: #fff;
        }

        .dashboard-logout {
            cursor: pointer;
        }

        .dashboard-main {
            min-width: 0;
            min-height: 100vh;
            transition: margin-left .2s ease-in-out;
        }

        .dashboard-topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            min-height: 72px;
            padding: .75rem 1.5rem;
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            box-shadow: 0 2px 8px rgb(0 0 0 / 8%);
        }

        .dashboard-topbar-start,
        .dashboard-topbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .dashboard-topbar-heading strong,
        .dashboard-topbar-heading small {
            display: block;
        }

        .dashboard-topbar-heading small {
            color: #6c757d;
        }

        .dashboard-topbar-user {
            color: #02245B;
            font-weight: 600;
        }

        .dashboard-topbar-avatar {
            display: inline-flex;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #FF5E14;
            color: #fff;
        }

        .dashboard-menu-toggle {
            border-color: #FF5E14;
            background: #FF5E14;
            color: #fff;
        }

        .dashboard-menu-toggle > .fa {
            transition: transform .2s ease-in-out;
        }

        .dashboard-menu-toggle.is-active > .fa {
            transform: rotate(90deg);
        }

        .dashboard-menu-toggle:hover,
        .dashboard-menu-toggle:focus {
            border-color: #FF5E14;
            background: #FF5E14;
            color: #fff;
        }

        .dashboard-sidebar-backdrop {
            display: none;
        }

        @media (min-width: 992px) {
            .dashboard-main {
                margin-left: 270px;
            }

            body.dashboard-sidebar-hidden .dashboard-sidebar {
                transform: translateX(-100%);
            }

            body.dashboard-sidebar-hidden .dashboard-main {
                margin-left: 0;
            }
        }

        @media (max-width: 991.98px) {
            .dashboard-sidebar {
                transform: translateX(-100%);
            }

            .dashboard-sidebar.is-open {
                transform: translateX(0);
            }

            .dashboard-sidebar-backdrop.is-visible {
                position: fixed;
                inset: 0;
                z-index: 1040;
                display: block;
                background: rgb(0 0 0 / 45%);
            }
        }
    </style>
</head>
<body>
    @yield('navbar')
    <div class="dashboard-sidebar-backdrop" id="dashboardSidebarBackdrop"></div>
    <div class="dashboard-main">
        <header class="dashboard-topbar">
            <div class="dashboard-topbar-start">
                <button type="button" class="btn dashboard-menu-toggle" id="dashboardSidebarToggle"
                    aria-controls="dashboardSidebar" aria-expanded="false" aria-label="Tampilkan menu">
                    <i class="fa fa-bars"></i>
                </button>
                <div class="dashboard-topbar-heading">
                    <strong>{{ Auth::user()->isAdmin() ? 'Panel Administrator' : 'Panel Pengguna' }}</strong>
                    <small>{{ config('app.name', 'Industro') }}</small>
                </div>
            </div>
            <div class="dashboard-topbar-user">
                <span class="dashboard-topbar-avatar"><i class="fa fa-user"></i></span>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </header>
        <main class="container-fluid px-0 bg-light">
            <div class="container py-5">
                @yield('content')
            </div>
        </main>
        @include('layouts.frontend.footer')
    </div>
    @include('layouts.frontend.js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('dashboardSidebar');
            const toggle = document.getElementById('dashboardSidebarToggle');
            const backdrop = document.getElementById('dashboardSidebarBackdrop');
            const desktopLayout = window.matchMedia('(min-width: 992px)');

            function setSidebarVisible(isVisible) {
                if (desktopLayout.matches) {
                    document.body.classList.toggle('dashboard-sidebar-hidden', !isVisible);
                    sidebar.classList.remove('is-open');
                    backdrop.classList.remove('is-visible');
                } else {
                    document.body.classList.remove('dashboard-sidebar-hidden');
                    sidebar.classList.toggle('is-open', isVisible);
                    backdrop.classList.toggle('is-visible', isVisible);
                }

                toggle.setAttribute('aria-expanded', String(isVisible));
                toggle.setAttribute('aria-label', isVisible ? 'Sembunyikan menu' : 'Tampilkan menu');
                toggle.classList.toggle('is-active', isVisible);
            }

            function closeSidebar() {
                setSidebarVisible(false);
            }

            toggle.addEventListener('click', function () {
                const isVisible = desktopLayout.matches
                    ? !document.body.classList.contains('dashboard-sidebar-hidden')
                    : sidebar.classList.contains('is-open');

                setSidebarVisible(!isVisible);
            });

            backdrop.addEventListener('click', closeSidebar);
            sidebar.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (!desktopLayout.matches) {
                        closeSidebar();
                    }
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeSidebar();
                }
            });

            desktopLayout.addEventListener('change', function (event) {
                const isVisible = event.matches
                    ? !document.body.classList.contains('dashboard-sidebar-hidden')
                    : sidebar.classList.contains('is-open');

                setSidebarVisible(isVisible);
            });

            setSidebarVisible(desktopLayout.matches);
        });
    </script>
</body>
</html>
