<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Galeri;

class GaleriController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        abort_if(auth()->user()->isAdmin(), 403);

        $galeris = Galeri::with('details')->latest()->paginate(12);

        return view('user.galeri.index', compact('galeris'));
    }

    public function show(Galeri $galeri)
    {
        abort_if(auth()->user()->isAdmin(), 403);

        $galeri->load('details');

        return view('user.galeri.show', compact('galeri'));
    }
}
