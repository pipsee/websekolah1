<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailGaleri;
use App\Models\Galeri;
use App\Support\PublicFileStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class GaleriController extends Controller
{
    public function __construct(private PublicFileStorage $files)
    {
    }

    public function index()
    {
        $galeris = Galeri::with('details')->latest()->paginate(12);

        return view('layouts.admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('layouts.admin.galeri.create');
    }

    public function show(Galeri $galeri)
    {
        $galeri->load('details');

        return view('layouts.admin.galeri.show', compact('galeri'));
    }

    public function edit(Galeri $galeri)
    {
        $galeri->load('details');

        return view('layouts.admin.galeri.edit', compact('galeri'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'fotos' => ['required', 'array', 'min:1', 'max:20'],
            'fotos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $slug = $this->uniqueSlug($validated['judul']);

        $storedPaths = $this->storePhotos($validated['fotos']);

        try {
            DB::transaction(function () use ($validated, $storedPaths, $slug): void {
                $galeri = Galeri::create([
                    'judul' => $validated['judul'],
                    'slug' => $slug,
                    'deskripsi' => $validated['deskripsi'] ?? null,
                ]);

                foreach ($storedPaths as $path) {
                    $galeri->details()->create(['foto' => $path]);
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPhotos($storedPaths, $exception);
            throw $exception;
        }

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function update(Request $request, Galeri $galeri)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'fotos' => ['nullable', 'array', 'max:20'],
            'fotos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $slug = $this->uniqueSlug($validated['judul'], $galeri->id);

        $storedPaths = [];

        try {
            if (! empty($validated['fotos'])) {
                $storedPaths = $this->storePhotos($validated['fotos']);
            }

            DB::transaction(function () use ($validated, $galeri, $storedPaths, $slug): void {
                $galeri->update([
                    'judul' => $validated['judul'],
                    'slug' => $slug,
                    'deskripsi' => $validated['deskripsi'] ?? null,
                ]);

                foreach ($storedPaths as $path) {
                    $galeri->details()->create(['foto' => $path]);
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPhotos($storedPaths, $exception);
            throw $exception;
        }

        return redirect()
            ->route('admin.galeri.edit', $galeri)
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        $galeri->load('details');
        $photoPaths = $galeri->details->pluck('foto')->all();

        DB::transaction(function () use ($galeri): void {
            $galeri->delete();
        });

        $this->deleteStoredPhotos($photoPaths);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }

    public function destroyPhoto(Galeri $galeri, DetailGaleri $detailGaleri)
    {
        abort_unless($galeri->details()->whereKey($detailGaleri->getKey())->exists(), 404);

        if ($galeri->details()->count() <= 1) {
            return back()->withErrors([
                'fotos' => 'Galeri harus memiliki minimal satu foto. Hapus seluruh galeri jika tidak diperlukan lagi.',
            ]);
        }

        $photoPath = $detailGaleri->foto;

        DB::transaction(function () use ($detailGaleri): void {
            $detailGaleri->delete();
        });

        $this->deleteStoredPhotos([$photoPath]);

        return redirect()
            ->route('admin.galeri.edit', $galeri)
            ->with('success', 'Foto berhasil dihapus.');
    }

    private function storePhotos(array $photos): array
    {
        $storedPaths = [];

        try {
            foreach ($photos as $photo) {
                $storedPaths[] = $this->files->store($photo, 'galeri');
            }
        } catch (Throwable $exception) {
            $this->deleteStoredPhotos($storedPaths, $exception);
            throw $exception;
        }

        return $storedPaths;
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title, '-') ?: 'galeri';
        $slug = $base;
        $suffix = 2;

        while (true) {
            $query = Galeri::where('slug', $slug);

            if ($ignoreId !== null) {
                $query->where('id', '!=', $ignoreId);
            }

            if (! $query->exists()) {
                return $slug;
            }

            $ending = '-'.$suffix++;
            $slug = rtrim(substr($base, 0, 255 - strlen($ending)), '-').$ending;
        }
    }

    private function deleteStoredPhotos(array $paths, ?Throwable $previous = null): void
    {
        foreach ($paths as $path) {
            try {
                $this->files->delete($path);
            } catch (Throwable $exception) {
                throw new RuntimeException(
                    'Gagal menghapus file foto galeri.',
                    0,
                    $previous ?? $exception
                );
            }
        }
    }
}
