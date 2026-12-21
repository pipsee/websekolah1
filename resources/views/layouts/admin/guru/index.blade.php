@extends('layouts.dashboard')

@section('navbar')
    @include('layouts.admin.navbar')
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <p class="text-primary text-uppercase fw-medium mb-1">Administrator</p>
                    <h1 class="display-6 mb-0">Data Guru</h1>
                </div>
                <a href="{{ route('admin.guru.create') }}" class="btn btn-primary px-4 py-3">
                    <i class="fa fa-plus me-2"></i>Tambah Guru
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm" role="alert">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ route('admin.guru.index') }}" class="mb-4">
                <div class="input-group">
                    <input type="search" name="search" value="{{ $search }}"
                        class="form-control @error('search') is-invalid @enderror"
                        placeholder="Cari nama, bidang, alamat, atau nomor HP" aria-label="Cari guru">
                    <button class="btn btn-primary" type="submit">
                        <i class="fa fa-search me-1"></i>Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary">Hapus pencarian</a>
                    @endif
                </div>
                @error('search')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </form>

            <section class="card border-0 shadow-sm">
                @if ($gurus->isEmpty())
                    <div class="card-body text-muted">
                        {{ $search !== '' ? 'Tidak ada data guru yang cocok dengan pencarian.' : 'Belum ada data guru.' }}
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Nama Guru</th>
                                    <th>Bidang</th>
                                    <th>No. HP</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($gurus as $guru)
                                    <tr>
                                        <td>
                                            @if ($guru->foto)
                                                <img src="{{ app(\App\Support\PublicFileStorage::class)->url($guru->foto) }}"
                                                    alt="Foto {{ $guru->nama_guru }}" class="rounded-circle"
                                                    width="48" height="48" style="object-fit: cover;">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $guru->nama_guru }}</td>
                                        <td>{{ $guru->bidang }}</td>
                                        <td>{{ $guru->no_hp }}</td>
                                        <td>
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('admin.guru.show', $guru) }}"
                                                    class="btn btn-sm btn-outline-primary">Detail</a>
                                                <a href="{{ route('admin.guru.edit', $guru) }}"
                                                    class="btn btn-sm btn-primary">Edit</a>
                                                <form method="POST" action="{{ route('admin.guru.destroy', $guru) }}"
                                                    onsubmit="return confirm('Hapus data guru ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body">{{ $gurus->links() }}</div>
                @endif
            </section>
        </div>
    </div>
@endsection
