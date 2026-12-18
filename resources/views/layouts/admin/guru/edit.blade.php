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
                <h1 class="display-6 mb-0">Edit Guru</h1>
            </div>
            @include('layouts.admin.guru.form', [
                'action' => route('admin.guru.update', $guru),
                'buttonText' => 'Simpan Perubahan',
                'method' => 'PUT',
            ])
        </div>
    </div>
@endsection
