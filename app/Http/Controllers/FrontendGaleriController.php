<?php

namespace App\Http\Controllers;

use App\Models\Galeri;

class FrontendGaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::with('details')->latest()->paginate(12);

        return view('frontend.galeri.index', compact('galeris'));
    }

    public function show(string $slug)
    {
        $galeri = Galeri::with('details')->where('slug', $slug)->firstOrFail();

        return view('frontend.galeri.show', compact('galeri'));
    }
}
