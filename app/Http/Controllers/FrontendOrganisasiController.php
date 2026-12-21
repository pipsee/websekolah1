<?php

namespace App\Http\Controllers;

use App\Models\FotoOrganisasi;
use App\Models\Organisasi;
use App\Support\PublicFileStorage;

class FrontendOrganisasiController extends Controller
{
    public function __construct(private PublicFileStorage $files)
    {
    }

    public function show(string $slug)
    {
        $organisasi = Organisasi::forPublicPage($slug);
        abort_unless(is_array($organisasi), 404);

        $gambar = [];
        $fotoBawaanDihapus = FotoOrganisasi::where('organisasi', $slug)
            ->where('is_hidden', true)
            ->pluck('foto')
            ->all();

        foreach ($organisasi['gambar'] as $file) {
            $path = 'frontend/img/organisasi/'.$file;
            if (file_exists(public_path($path)) && ! in_array($path, $fotoBawaanDihapus, true)) {
                $gambar[] = [
                    'url' => asset($path),
                    'nama' => $file,
                ];
            }
        }

        $fotoUnggahan = FotoOrganisasi::where('organisasi', $slug)
            ->where('is_hidden', false)
            ->oldest()
            ->get();

        foreach ($fotoUnggahan as $foto) {
            $gambar[] = [
                'url' => $this->files->url($foto->foto),
                'nama' => basename($foto->foto),
            ];
        }

        $organisasi['gambar'] = $gambar;
        return view('frontend.organisasi.gallery', compact('organisasi'));
    }
}
