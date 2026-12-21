<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Support\PublicFileStorage;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class SiswaController extends Controller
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
        $query = Siswa::with('guru');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('nama_siswa', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhereHas('guru', function ($guruQuery) use ($search) {
                        $guruQuery->where('nama_guru', 'like', "%{$search}%")
                            ->orWhere('bidang', 'like', "%{$search}%");
                    });
            });
        }

        $siswas = $query->latest()->paginate(12)->withQueryString();

        return view('layouts.admin.siswa.index', compact('siswas', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = new Siswa();
        $gurus = Guru::orderBy('nama_guru')->get();

        return view('layouts.admin.siswa.create', compact('siswa', 'gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'guru_id' => ['required', 'integer', 'exists:gurus,id'],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $fotoPath = $this->storePhoto($request, 'siswa');

        try {
            Siswa::create(array_merge($validated, ['foto' => $fotoPath]));
        } catch (Throwable $exception) {
            $this->deletePhoto($fotoPath, $exception);
            throw $exception;
        }

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        $siswa->load('guru');

        return view('layouts.admin.siswa.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        $gurus = Guru::orderBy('nama_guru')->get();

        return view('layouts.admin.siswa.edit', compact('siswa', 'gurus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'guru_id' => ['required', 'integer', 'exists:gurus,id'],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $oldFotoPath = $siswa->foto;
        $fotoPath = $this->storePhoto($request, 'siswa');

        try {
            $siswa->update(array_merge($validated, $fotoPath ? ['foto' => $fotoPath] : []));
        } catch (Throwable $exception) {
            $this->deletePhoto($fotoPath, $exception);
            throw $exception;
        }

        if ($fotoPath) {
            $this->deletePhoto($oldFotoPath);
        }

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        $fotoPath = $siswa->foto;
        $siswa->delete();
        $this->deletePhoto($fotoPath);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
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
