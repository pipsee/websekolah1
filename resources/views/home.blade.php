@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.user.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if (session('status'))
                <div class="alert alert-success border-0 shadow-sm" role="alert">
                    <i class="fa fa-check-circle me-2"></i>{{ session('status') }}
                </div>
            @endif

            <section class="bg-dark text-white p-4 p-md-5 mb-4">
                <div class="row align-items-center g-4">
                    <div class="col-md">
                        <p class="text-primary text-uppercase fw-medium mb-2">User Dashboard</p>
                        <h1 class="display-6 text-white mb-2">Welcome, {{ Auth::user()->name }}</h1>
                        <p class="mb-0 text-light">You are signed in and ready to manage your account.</p>
                    </div>
                </div>
            </section>

            <div class="row g-4">
                <div class="col-md-4">
                    <section class="bg-white border p-4 h-100">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 btn-square bg-primary text-white me-3">
                                <i class="fa fa-user"></i>
                            </div>
                            <div>
                                <p class="text-uppercase text-primary fw-medium mb-1">Account</p>
                                <h2 class="h5 mb-0">{{ Auth::user()->name }}</h2>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="col-md-4">
                    <section class="bg-white border p-4 h-100">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 btn-square bg-primary text-white me-3">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-uppercase text-primary fw-medium mb-1">Email address</p>
                                <h2 class="h5 mb-0">{{ Auth::user()->email }}</h2>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="col-md-4">
                    <section class="bg-white border p-4 h-100">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 btn-square bg-primary text-white me-3">
                                <i class="fa fa-user-tag"></i>
                            </div>
                            <div>
                                <p class="text-uppercase text-primary fw-medium mb-1">Role</p>
                                <h2 class="h5 mb-0">{{ ucfirst(Auth::user()->role) }}</h2>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
