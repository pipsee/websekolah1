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
                    <h1 class="display-6 mb-0">Data Siswa</h1>
                </div>
                <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary px-4 py-3">
                    <i class="fa fa-plus me-2"></i>Tambah Siswa
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm" role="alert">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ route('admin.siswa.index') }}" class="mb-4">
                <div class="input-group">
                    <input type="search" name="search" value="{{ $search }}"
                        class="form-control @error('search') is-invalid @enderror"
                        placeholder="Cari nama siswa, kelas, atau guru" aria-label="Cari siswa">
                    <button class="btn btn-primary" type="submit">
                        <i class="fa fa-search me-1"></i>Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">Hapus pencarian</a>
                    @endif
                </div>
                @error('search')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </form>

            <section class="card border-0 shadow-sm">
                @if ($siswas->isEmpty())
                    <div class="card-body text-muted">
                        {{ $search !== '' ? 'Tidak ada data siswa yang cocok dengan pencarian.' : 'Belum ada data siswa.' }}
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Guru pembimbing</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($siswas as $siswa)
                                    <tr>
                                        <td>
                                            @if ($siswa->foto)
                                                <img src="{{ app(\App\Support\PublicFileStorage::class)->url($siswa->foto) }}"
                                                    alt="Foto {{ $siswa->nama_siswa }}" class="rounded-circle"
                                                    width="48" height="48" style="object-fit: cover;">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $siswa->nama_siswa }}</td>
                                        <td>{{ $siswa->kelas }}</td>
                                        <td>{{ $siswa->guru->nama_guru }}</td>
                                        <td>
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('admin.siswa.show', $siswa) }}"
                                                    class="btn btn-sm btn-outline-primary">Detail</a>
                                                <a href="{{ route('admin.siswa.edit', $siswa) }}"
                                                    class="btn btn-sm btn-primary">Edit</a>
                                                <form method="POST" action="{{ route('admin.siswa.destroy', $siswa) }}"
                                                    onsubmit="return confirm('Hapus data siswa ini?')">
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
                    <div class="card-body">{{ $siswas->links() }}</div>
                @endif
            </section>
        </div>
    </div>
@endsection
