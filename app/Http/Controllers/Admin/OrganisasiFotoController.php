<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FotoOrganisasi;
use App\Models\Organisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class OrganisasiFotoController extends Controller
{
    public function index()
    {
        $organisasi = Organisasi::allForPublicPage();
        $fotoUnggahan = FotoOrganisasi::where('is_hidden', false)
            ->latest()
            ->get()
            ->groupBy('organisasi');
        $fotoBawaanDihapus = FotoOrganisasi::where('is_hidden', true)->pluck('foto')->all();

        return view(
            'layouts.admin.organisasi.index',
            compact('organisasi', 'fotoUnggahan', 'fotoBawaanDihapus')
        );
    }

    public function storeOrganization(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'slug' => ['nullable', 'string', 'max:40', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:organisasi,slug'],
            'ikon' => ['nullable', 'string', 'max:50'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['nama']);
        if ($slug === '') {
            return back()->withErrors(['nama' => 'Nama organisasi tidak dapat dijadikan slug.'])->withInput();
        }

        $slug = $this->uniqueSlug($slug);

        Organisasi::create([
            'slug' => $slug,
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
            'ikon' => $validated['ikon'] ?? 'fa-users',
        ]);

        return redirect()
            ->route('admin.organisasi.index')
            ->with('success', 'Organisasi '.$validated['nama'].' berhasil ditambahkan.');
    }

    public function updateInfo(Request $request, string $slug)
    {
        $this->organisasi($slug);

        $validated = $request->validate([
            'organisasi.'.$slug.'.nama' => ['required', 'string', 'max:120'],
            'organisasi.'.$slug.'.deskripsi' => ['required', 'string', 'max:2000'],
            'organisasi.'.$slug.'.ikon' => ['nullable', 'string', 'max:50'],
        ]);
        $data = $validated['organisasi'][$slug];

        Organisasi::updateOrCreate(
            ['slug' => $slug],
            [
                'nama' => $data['nama'],
                'deskripsi' => $data['deskripsi'],
                'ikon' => $data['ikon'] ?? null,
            ]
        );

        return redirect()
            ->route('admin.organisasi.index')
            ->with('success', 'Informasi '.$data['nama'].' berhasil diperbarui.');
    }

    public function store(Request $request, string $slug)
    {
        $this->organisasi($slug);

        $validated = $request->validate([
            'fotos' => ['required', 'array', 'min:1', 'max:20'],
            'fotos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $storedPaths = [];

        try {
            foreach ($validated['fotos'] as $foto) {
                $path = $foto->store('organisasi/'.$slug, 'public');

                if ($path === false) {
                    throw new RuntimeException('Foto organisasi gagal disimpan.');
                }

                $storedPaths[] = $path;
            }

            DB::transaction(function () use ($storedPaths, $slug): void {
                foreach ($storedPaths as $path) {
                    FotoOrganisasi::create([
                        'organisasi' => $slug,
                        'foto' => $path,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPhotos($storedPaths, $exception);
            throw $exception;
        }

        return redirect()
            ->route('admin.organisasi.index')
            ->with('success', 'Foto '.$this->organisasi($slug)['nama'].' berhasil ditambahkan.');
    }

    public function update(Request $request, string $slug, FotoOrganisasi $foto)
    {
        $organisasi = $this->organisasi($slug);
        abort_unless($foto->organisasi === $slug && ! $foto->is_hidden, 404);

        $validated = $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $pathBaru = $validated['foto']->store('organisasi/'.$slug, 'public');
        if ($pathBaru === false) {
            throw new RuntimeException('Foto organisasi gagal disimpan.');
        }

        $pathLama = $foto->foto;

        try {
            DB::transaction(function () use ($foto, $pathBaru): void {
                $foto->update(['foto' => $pathBaru]);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPhotos([$pathBaru], $exception);
            throw $exception;
        }

        $this->deleteStoredPhotos([$pathLama]);

        return redirect()
            ->route('admin.organisasi.index')
            ->with('success', 'Foto '.$organisasi['nama'].' berhasil diperbarui.');
    }

    public function destroy(string $slug, FotoOrganisasi $foto)
    {
        $this->organisasi($slug);
        abort_unless($foto->organisasi === $slug && ! $foto->is_hidden, 404);

        $path = $foto->foto;
        DB::transaction(function () use ($foto): void {
            $foto->delete();
        });

        $this->deleteStoredPhotos([$path]);

        return redirect()
            ->route('admin.organisasi.index')
            ->with('success', 'Foto '.$this->organisasi($slug)['nama'].' berhasil dihapus.');
    }

    public function destroyDefault(string $slug, string $filename)
    {
        $organisasi = $this->organisasi($slug);
        abort_unless(in_array($filename, $organisasi['gambar'], true), 404);

        $path = 'frontend/img/organisasi/'.$filename;
        abort_unless(file_exists(public_path($path)), 404);

        FotoOrganisasi::updateOrCreate(
            ['organisasi' => $slug, 'foto' => $path],
            ['is_hidden' => true]
        );

        return redirect()
            ->route('admin.organisasi.index')
            ->with('success', 'Foto bawaan '.$organisasi['nama'].' dihapus dari galeri.');
    }

    private function organisasi(string $slug): array
    {
        $organisasi = Organisasi::forPublicPage($slug);
        abort_unless(is_array($organisasi), 404);

        return $organisasi;
    }

    private function deleteStoredPhotos(array $paths, ?Throwable $previous = null): void
    {
        foreach ($paths as $path) {
            if (! Storage::disk('public')->delete($path)) {
                throw new RuntimeException('Gagal menghapus file foto organisasi.', 0, $previous);
            }
        }
    }

    private function uniqueSlug(string $slug): string
    {
        $base = $slug;
        $number = 2;

        while (Organisasi::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$number;
            $number++;
        }

        return $slug;
    }
}
