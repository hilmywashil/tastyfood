<?php

use App\Http\Controllers\Admin\AdminBeritaController;
use App\Http\Controllers\Admin\AdminGaleriController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/admin/berita', [AdminBeritaController::class, 'index'])->name('admin.berita');
    Route::get('/admin/berita/create', [AdminBeritaController::class, 'showCreate'])->name('admin.berita.create');
    Route::post('/admin/berita', [AdminBeritaController::class, 'store'])->name('admin.berita.store');
    Route::get('/admin/berita/{berita:slug}/edit', [AdminBeritaController::class, 'edit'])->name('admin.berita.edit');
    Route::put('/admin/berita/{berita:slug}', [AdminBeritaController::class, 'update'])->name('admin.berita.update');
    Route::delete('/admin/berita/{berita:slug}', [AdminBeritaController::class, 'destroy'])->name('admin.berita.destroy');

    Route::get('/admin/galeri', [AdminGaleriController::class, 'index'])->name('admin.galeri');
    Route::get('/admin/galeri/create', [AdminGaleriController::class, 'showCreate'])->name('admin.galeri.create');
    Route::post('/admin/galeri', [AdminGaleriController::class, 'store'])->name('admin.galeri.store');
    Route::get('/admin/galeri/{galeri}/edit', [AdminGaleriController::class, 'edit'])->name('admin.galeri.edit');
    Route::put('/admin/galeri/{galeri}', [AdminGaleriController::class, 'update'])->name('admin.galeri.update');
    Route::delete('/admin/galeri/{galeri}', [AdminGaleriController::class, 'destroy'])->name('admin.galeri.destroy');

    Route::get('/admin/messages', [AdminMessageController::class, 'index'])->name('admin.message');
    Route::get('/admin/messages/{id}', [AdminMessageController::class, 'show'])->name('admin.message.show');
    Route::post('/admin/messages/{id}/mark-as-read', [AdminMessageController::class, 'markAsRead'])->name('admin.message.markAsRead');
    Route::post('/admin/messages/{id}/mark-as-unread', [AdminMessageController::class, 'markAsUnread'])->name('admin.message.markAsUnread');
    Route::delete('/admin/messages/{id}', [AdminMessageController::class, 'destroy'])->name('admin.message.delete');

});

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/tentang', 'pages.tentang')->name('tentang');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');

