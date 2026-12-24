<?php

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BeritaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/data-siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/data-siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/data-siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/data-siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/data-siswa/{id}/update', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/data-siswa/{id}/destroy', [SiswaController::class, 'destroy'])->name('siswa.destroy');

Route::get('images/{folder}/{filename}', function ($folder, $filename) {
    $path = storage_path('app/images/' . $folder . '/' . $filename);

    if (!file_exists($path)) {
        abort(500);
    }

    $file = file_get_contents($path);
    $type = mime_content_type($path);

    return response($file, 200, ['Content-Type' => $type]);
})->name('show-image');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
Route::post('/berita/store', [BeritaController::class, 'store'])->name('berita.store');
Route::get('/berita/{slug}/show', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/berita/{slug}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
Route::put('/berita/{slug}/update', [BeritaController::class, 'update'])->name('berita.update');
Route::delete('/berita/{slug}/destroy', [BeritaController::class, 'destroy'])->   name('berita.destroy');
