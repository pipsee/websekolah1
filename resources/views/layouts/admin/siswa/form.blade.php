<section class="bg-white border p-4 p-md-5">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
        @csrf
        @if (isset($method))
            @method($method)
        @endif

        <div class="mb-3">
            <label for="nama_siswa" class="form-label">Nama Siswa</label>
            <input id="nama_siswa" name="nama_siswa" type="text"
                class="form-control @error('nama_siswa') is-invalid @enderror"
                value="{{ old('nama_siswa', $siswa->nama_siswa) }}" maxlength="255" required>
            @error('nama_siswa')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="kelas" class="form-label">Kelas</label>
            <input id="kelas" name="kelas" type="text"
                class="form-control @error('kelas') is-invalid @enderror"
                value="{{ old('kelas', $siswa->kelas) }}" maxlength="255" required>
            @error('kelas')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <label for="guru_id" class="form-label">Guru</label>
            <select id="guru_id" name="guru_id"
                class="form-select @error('guru_id') is-invalid @enderror" required>
                <option value="">Pilih guru</option>
                @foreach ($gurus as $guru)
                    <option value="{{ $guru->id }}"
                        @selected((string) old('guru_id', $siswa->guru_id) === (string) $guru->id)>
                        {{ $guru->nama_guru }} — {{ $guru->bidang }}
                    </option>
                @endforeach
            </select>
            @error('guru_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if ($gurus->isEmpty())
                <div class="form-text text-danger">Tambahkan data guru terlebih dahulu sebelum menambah siswa.</div>
            @endif
        </div>
        <div class="mb-4">
            <label for="foto" class="form-label">Foto Siswa (opsional)</label>
            @if ($siswa->foto)
                <div class="mb-2">
                    <img src="{{ app(\App\Support\PublicFileStorage::class)->url($siswa->foto) }}" alt="Foto {{ $siswa->nama_siswa }}"
                        class="img-thumbnail" style="max-height: 180px;">
                </div>
            @endif
            <input id="foto" name="foto" type="file"
                class="form-control @error('foto') is-invalid @enderror"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <div class="form-text">JPG, PNG, atau WEBP. Maksimal 5 MB. Kosongkan jika tidak ingin mengganti foto.</div>
            @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary px-4 py-3" @disabled($gurus->isEmpty())>
            <i class="fa fa-save me-2"></i>{{ $buttonText }}
        </button>
    </form>
</section>
