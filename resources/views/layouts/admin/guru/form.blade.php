<section class="bg-white border p-4 p-md-5">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
        @csrf
        @if (isset($method))
            @method($method)
        @endif

        <div class="mb-3">
            <label for="nama_guru" class="form-label">Nama Guru</label>
            <input id="nama_guru" name="nama_guru" type="text"
                class="form-control @error('nama_guru') is-invalid @enderror"
                value="{{ old('nama_guru', $guru->nama_guru) }}" maxlength="255" required>
            @error('nama_guru')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="bidang" class="form-label">Bidang</label>
            <input id="bidang" name="bidang" type="text"
                class="form-control @error('bidang') is-invalid @enderror"
                value="{{ old('bidang', $guru->bidang) }}" maxlength="255" required>
            @error('bidang')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" maxlength="255"
                class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $guru->alamat) }}</textarea>
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <label for="no_hp" class="form-label">No. HP</label>
            <input id="no_hp" name="no_hp" type="text"
                class="form-control @error('no_hp') is-invalid @enderror"
                value="{{ old('no_hp', $guru->no_hp) }}" maxlength="255" required>
            @error('no_hp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <label for="foto" class="form-label">Foto Guru (opsional)</label>
            @if ($guru->foto)
                <div class="mb-2">
                    <img src="{{ app(\App\Support\PublicFileStorage::class)->url($guru->foto) }}" alt="Foto {{ $guru->nama_guru }}"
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
        <button type="submit" class="btn btn-primary px-4 py-3">
            <i class="fa fa-save me-2"></i>{{ $buttonText }}
        </button>
    </form>
</section>
