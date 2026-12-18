<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.home')
            : redirect()->route('user.home');
    }

    public function admin()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('admin.home');
    }

    public function user()
    {
        abort_if(auth()->user()->isAdmin(), 403);

        return view('home');
    }
}
