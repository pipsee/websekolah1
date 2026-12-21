@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.admin.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-11">
            <header class="mb-4">
                <p class="text-primary text-uppercase fw-medium mb-1">Administrator</p>
                <h1 class="display-6 mb-0">Foto Organisasi</h1>
                <p class="text-muted mt-2 mb-0">Unggah dan kelola dokumentasi untuk setiap organisasi siswa.</p>
            </header>

            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm" role="alert">
                    <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm" role="alert">
                    <p class="fw-semibold mb-1">Periksa kembali formulir organisasi:</p>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Tambah Organisasi</h2>
                    <form method="POST" action="{{ route('admin.organisasi.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="organisasi-nama" class="form-label">Nama organisasi</label>
                                <input id="organisasi-nama" name="nama" type="text" class="form-control"
                                    value="{{ old('nama') }}" maxlength="120" required>
                            </div>
                            <div class="col-md-3">
                                <label for="organisasi-slug" class="form-label">Slug <span class="text-muted">(opsional)</span></label>
                                <input id="organisasi-slug" name="slug" type="text" class="form-control"
                                    value="{{ old('slug') }}" maxlength="40"
                                    pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                                    placeholder="contoh: futsal">
                            </div>
                            <div class="col-md-2">
                                <label for="organisasi-ikon" class="form-label">Ikon</label>
                                <input id="organisasi-ikon" name="ikon" type="text" class="form-control"
                                    value="{{ old('ikon', 'fa-users') }}" maxlength="50"
                                    placeholder="fa-users">
                            </div>
                            <div class="col-md-4">
                                <label for="organisasi-deskripsi" class="form-label">Deskripsi</label>
                                <textarea id="organisasi-deskripsi" name="deskripsi" class="form-control"
                                    rows="2" maxlength="2000" required>{{ old('deskripsi') }}</textarea>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-plus-circle me-2"></i>Tambah Organisasi
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <div class="row g-4">
                @foreach ($organisasi as $slug => $data)
                    <div class="col-12">
                        <section class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                                    <div>
                                        <h2 class="h4 mb-1">{{ $data['nama'] }}</h2>
                                        <p class="text-muted small mb-0">
                                            {{ $fotoUnggahan->get($slug, collect())->count() }} foto tambahan diunggah
                                        </p>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('admin.organisasi.update', $slug) }}"
                                    class="mb-4 p-3 bg-light rounded">
                                    @csrf
                                    @method('PUT')
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-4">
                                            <label for="nama-{{ $slug }}" class="form-label">Nama organisasi</label>
                                            <input id="nama-{{ $slug }}" name="organisasi[{{ $slug }}][nama]"
                                                type="text" class="form-control"
                                                value="{{ old('organisasi.'.$slug.'.nama', $data['nama']) }}"
                                                maxlength="120" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="deskripsi-{{ $slug }}" class="form-label">Deskripsi</label>
                                            <textarea id="deskripsi-{{ $slug }}" name="organisasi[{{ $slug }}][deskripsi]"
                                                class="form-control" rows="2" maxlength="2000" required>{{ old('organisasi.'.$slug.'.deskripsi', $data['deskripsi']) }}</textarea>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-outline-primary w-100">
                                                <i class="fa fa-save me-1" aria-hidden="true"></i>Simpan
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('admin.organisasi.foto.store', $slug) }}"
                                    enctype="multipart/form-data" class="mb-4">
                                    @csrf
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-9">
                                            <label for="fotos-{{ $slug }}" class="form-label">Tambah foto dokumentasi</label>
                                            <input id="fotos-{{ $slug }}" name="fotos[]" type="file"
                                                class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                                multiple required>
                                            <div class="form-text">JPG, PNG, atau WEBP. Maksimal 5 MB per foto, hingga 20 foto sekali unggah.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fa fa-upload me-2"></i>Unggah Foto
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <div class="row g-3">
                                    @foreach ($data['gambar'] as $gambar)
                                        @if (file_exists(public_path('frontend/img/organisasi/'.$gambar))
                                            && ! in_array('frontend/img/organisasi/'.$gambar, $fotoBawaanDihapus, true))
                                            <div class="col-6 col-md-4 col-xl-3">
                                                <figure class="mb-0">
                                                    <img src="{{ asset('frontend/img/organisasi/'.$gambar) }}"
                                                        alt="Dokumentasi {{ $data['nama'] }}"
                                                        class="img-fluid w-100 rounded"
                                                        style="height: 180px; object-fit: contain; background: #f8f9fa;">
                                                    <figcaption class="d-flex justify-content-between align-items-center gap-2 mt-2">
                                                        <span class="text-muted small">Foto bawaan</span>
                                                        <form method="POST"
                                                            action="{{ route('admin.organisasi.foto.default.destroy', [$slug, $gambar]) }}"
                                                            onsubmit="return confirm('Hapus foto bawaan {{ $data['nama'] }} dari galeri?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                aria-label="Hapus foto bawaan {{ $data['nama'] }}">
                                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                            </button>
                                                        </form>
                                                    </figcaption>
                                                </figure>
                                            </div>
                                        @endif
                                    @endforeach

                                    @foreach ($fotoUnggahan->get($slug, collect()) as $foto)
                                        <div class="col-6 col-md-4 col-xl-3">
                                            <figure class="mb-0">
                                                <img src="{{ app(\App\Support\PublicFileStorage::class)->url($foto->foto) }}"
                                                    alt="Dokumentasi {{ $data['nama'] }}"
                                                    class="img-fluid w-100 rounded"
                                                    style="height: 180px; object-fit: cover;">
                                                <figcaption class="d-flex justify-content-between align-items-center gap-2 mt-2">
                                                    <span class="text-muted small text-truncate">{{ basename($foto->foto) }}</span>
                                                    <form method="POST"
                                                        action="{{ route('admin.organisasi.foto.destroy', [$slug, $foto]) }}"
                                                        onsubmit="return confirm('Hapus foto dokumentasi {{ $data['nama'] }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            aria-label="Hapus foto {{ $data['nama'] }}">
                                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                        </button>
                                                    </form>
                                                </figcaption>
                                                <form method="POST"
                                                    action="{{ route('admin.organisasi.foto.update', [$slug, $foto]) }}"
                                                    enctype="multipart/form-data" class="mt-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="input-group input-group-sm">
                                                        <input type="file" name="foto" class="form-control"
                                                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                                            aria-label="Pilih foto pengganti untuk {{ $data['nama'] }}"
                                                            required>
                                                        <button type="submit" class="btn btn-outline-primary">
                                                            Ganti
                                                        </button>
                                                    </div>
                                                </form>
                                            </figure>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
