<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Support\PublicFileStorage;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class GuruController extends Controller
{
    public function __construct(private PublicFileStorage $files)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');
        $query = Guru::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('nama_guru', 'like', "%{$search}%")
                    ->orWhere('bidang', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $gurus = $query->latest()->paginate(12)->withQueryString();

        return view('layouts.admin.guru.index', compact('gurus', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $guru = new Guru();

        return view('layouts.admin.guru.create', compact('guru'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_guru' => ['required', 'string', 'max:255'],
            'bidang' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $fotoPath = $this->storePhoto($request, 'guru');

        try {
            Guru::create(array_merge($validated, ['foto' => $fotoPath]));
        } catch (Throwable $exception) {
            $this->deletePhoto($fotoPath, $exception);
            throw $exception;
        }

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guru $guru)
    {
        return view('layouts.admin.guru.show', compact('guru'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guru $guru)
    {
        return view('layouts.admin.guru.edit', compact('guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nama_guru' => ['required', 'string', 'max:255'],
            'bidang' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $oldFotoPath = $guru->foto;
        $fotoPath = $this->storePhoto($request, 'guru');

        try {
            $guru->update(array_merge($validated, $fotoPath ? ['foto' => $fotoPath] : []));
        } catch (Throwable $exception) {
            $this->deletePhoto($fotoPath, $exception);
            throw $exception;
        }

        if ($fotoPath) {
            $this->deletePhoto($oldFotoPath);
        }

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guru $guru)
    {
        $fotoPath = $guru->foto;
        $siswaFotoPaths = Siswa::where('guru_id', $guru->id)
            ->whereNotNull('foto')
            ->pluck('foto');

        $guru->delete();
        $this->deletePhoto($fotoPath);
        foreach ($siswaFotoPaths as $siswaFotoPath) {
            $this->deletePhoto($siswaFotoPath);
        }

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
    }

    private function storePhoto(Request $request, string $directory): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }

        return $this->files->store($request->file('foto'), $directory);
    }

    private function deletePhoto(?string $path, ?Throwable $previous = null): void
    {
        if ($path !== null) {
            try {
                $this->files->delete($path);
            } catch (Throwable $exception) {
                throw new RuntimeException('Gagal menghapus file foto.', 0, $previous ?? $exception);
            }
        }
    }
}
