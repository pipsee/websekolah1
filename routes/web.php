<?php

use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\OrganisasiFotoController;
use App\Http\Controllers\FrontendGaleriController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\FrontendOrganisasiController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\User\GaleriController as UserGaleriController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', [FrontendController::class, 'index'])->name('index');
Route::view('/RPL', 'RPL')->name('rpl');
Route::get('/galeri', [FrontendGaleriController::class, 'index'])->name('galeri.index');
Route::get('/galeri/{slug}', [FrontendGaleriController::class, 'show'])->name('galeri.show');
Route::get('/organisasi/{slug}/galeri', [FrontendOrganisasiController::class, 'show'])
    ->name('organisasi.gallery');
Route::get('/jurusan/{slug}', [FrontendController::class, 'jurusan'])->name('jurusan.show');
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    Route::get('/home', [HomeController::class, 'user'])->name('home');
    Route::get('/galeri', [UserGaleriController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/{galeri}', [UserGaleriController::class, 'show'])->name('galeri.show');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/home', [HomeController::class, 'admin'])->name('home');
        Route::resource('galeri', GaleriController::class);
        Route::get('/organisasi', [OrganisasiFotoController::class, 'index'])->name('organisasi.index');
        Route::post('/organisasi', [OrganisasiFotoController::class, 'storeOrganization'])->name('organisasi.store');
        Route::put('/organisasi/{slug}', [OrganisasiFotoController::class, 'updateInfo'])
            ->name('organisasi.update');
        Route::post('/organisasi/{slug}/foto', [OrganisasiFotoController::class, 'store'])
            ->name('organisasi.foto.store');
        Route::delete('/organisasi/{slug}/foto-bawaan/{filename}', [OrganisasiFotoController::class, 'destroyDefault'])
            ->name('organisasi.foto.default.destroy');
        Route::put('/organisasi/{slug}/foto/{foto}', [OrganisasiFotoController::class, 'update'])
            ->name('organisasi.foto.update');
        Route::delete('/organisasi/{slug}/foto/{foto}', [OrganisasiFotoController::class, 'destroy'])
            ->name('organisasi.foto.destroy');
        Route::resource('guru', GuruController::class);
        Route::resource('siswa', SiswaController::class);
        Route::delete('/galeri/{galeri}/foto/{detailGaleri}', [GaleriController::class, 'destroyPhoto'])
            ->name('galeri.foto.destroy');
    });
