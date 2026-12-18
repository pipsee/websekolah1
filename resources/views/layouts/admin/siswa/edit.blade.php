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
                <h1 class="display-6 mb-0">Edit Siswa</h1>
            </div>
            @include('layouts.admin.siswa.form', [
                'action' => route('admin.siswa.update', $siswa),
                'buttonText' => 'Simpan Perubahan',
                'method' => 'PUT',
            ])
        </div>
    </div>
@endsection
