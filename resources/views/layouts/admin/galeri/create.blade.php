@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.admin.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <a href="{{ route('admin.galeri.index') }}" class="text-primary text-decoration-none">
                    <i class="fa fa-arrow-left me-2"></i>Kembali ke Galeri
                </a>
                <p class="text-primary text-uppercase fw-medium mt-3 mb-1">Administrator</p>
                <h1 class="display-6 mb-0">Tambah Galeri</h1>
            </div>

            <section class="bg-white border p-4 p-md-5">
                <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Galeri</label>
                        <input id="judul" name="judul" type="text"
                            class="form-control @error('judul') is-invalid @enderror"
                            value="{{ old('judul') }}" maxlength="255" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug-preview" class="form-label">Slug URL</label>
                        <input id="slug-preview" type="text" class="form-control" readonly>
                        <div class="form-text">
                            Slug dibuat otomatis dari judul. URL galeri:
                            <code>/galeri/<span id="slug-url-preview"></span></code>.
                            Contoh: <strong>Harga Emas Hari Ini</strong> menjadi
                            <code>harga-emas-hari-ini</code>. Jika judul sama, sistem menambahkan nomor agar URL unik.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi (opsional)</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="5000"
                            class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="fotos" class="form-label">Foto Galeri</label>
                        <input id="fotos" name="fotos[]" type="file"
                            class="form-control @error('fotos') is-invalid @enderror @error('fotos.*') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required>
                        <div class="form-text">Pilih 1-20 foto JPG, PNG, atau WEBP. Maksimal 5 MB per foto.</div>
                        @error('fotos')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        @error('fotos.*')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary px-4 py-3">
                        <i class="fa fa-upload me-2"></i>Simpan Galeri
                    </button>
                </form>
            </section>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const title = document.getElementById('judul');
            const slug = document.getElementById('slug-preview');
            const urlSlug = document.getElementById('slug-url-preview');

            function updateSlugPreview() {
                const value = title.value
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-|-$/g, '');

                slug.value = value;
                urlSlug.textContent = value || 'slug-galeri';
            }

            title.addEventListener('input', updateSlugPreview);
            updateSlugPreview();
        });
    </script>
@endsection
