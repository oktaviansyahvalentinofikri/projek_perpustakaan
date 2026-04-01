<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\PetugasController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'landing')->name('landing');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| AUTH (GUEST ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'authenticate'])
        ->name('login.process');

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| LOGOUT (AUTH ONLY)
|--------------------------------------------------------------------------
*/
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('dashboard.admin');

    Route::get('/dashboard/petugas', [DashboardController::class, 'petugas'])
        ->middleware('role:admin,petugas')
        ->name('dashboard.petugas');

    Route::get('/dashboard/user', [DashboardController::class, 'user'])
        ->middleware('role:user')
        ->name('dashboard.user');

    /*
    |--------------------------------------------------------------------------
    | QUICK PINJAM (SEMUA USER LOGIN)
    |--------------------------------------------------------------------------
    */
    Route::post('/pinjam/{id}', [PeminjamanController::class, 'pinjam'])
        ->name('peminjaman.pinjam');
});

/*
|--------------------------------------------------------------------------
| REVIEW (SEMUA ROLE LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/reviews', [ReviewController::class, 'index'])
        ->name('reviews.index');

    Route::get('/reviews/create', [ReviewController::class, 'create'])
        ->middleware('role:user')
        ->name('reviews.create');

    Route::post('/reviews', [ReviewController::class, 'store'])
        ->middleware('role:user')
        ->name('reviews.store');

    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('reviews.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN + PETUGAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,petugas'])
    ->prefix('admin')
    ->group(function () {

        Route::resource('books', BookController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('users', UserController::class);

        /*
        |--------------------------------------------------------------------------
        | LAPORAN
        |--------------------------------------------------------------------------
        */
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])
            ->name('laporan.cetak');

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT
        |--------------------------------------------------------------------------
        */
        Route::get('/riwayat/peminjaman',
            [PeminjamanController::class, 'riwayatPeminjaman'])
            ->name('admin.riwayat.peminjaman');

        Route::get('/riwayat/pengembalian',
            [PeminjamanController::class, 'riwayatPengembalian'])
            ->name('admin.riwayat.pengembalian');

        /*
        |--------------------------------------------------------------------------
        | APPROVAL PEMINJAMAN
        |--------------------------------------------------------------------------
        */
        Route::get('/peminjaman/pending',
            [PeminjamanController::class, 'pending'])
            ->name('admin.peminjaman.pending');

        Route::post('/peminjaman/{id}/approve',
            [PeminjamanController::class, 'approve'])
            ->name('admin.peminjaman.approve');

        Route::post('/peminjaman/{id}/reject',
            [PeminjamanController::class, 'reject'])
            ->name('admin.peminjaman.reject');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::resource('petugas', PetugasController::class)
            ->parameters([
                'petugas' => 'petugas'
            ]);
});

/*
|--------------------------------------------------------------------------
| USER ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/books', [BookController::class, 'index'])
        ->name('user.books.index');

    Route::get('/books/{book}', [BookController::class, 'show'])
        ->name('user.books.show');

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    Route::get('/peminjaman/debug-images', [PeminjamanController::class, 'debugImages'])
        ->name('peminjaman.debug-images');
    
    Route::get('/peminjaman/pilih-buku', [PeminjamanController::class, 'pilihBuku'])
        ->name('peminjaman.pilih-buku');
    
    Route::get('/peminjaman/form/{id}', [PeminjamanController::class, 'formTanggal'])
        ->name('peminjaman.form');
    
    Route::post('/peminjaman/store/{id}', [PeminjamanController::class, 'storeWithDate'])
        ->name('peminjaman.store-with-date');

    Route::resource('peminjaman', PeminjamanController::class)
        ->only(['index', 'create', 'store']);

    Route::post('/peminjaman/{id}/kembali',
        [PeminjamanController::class, 'kembali'])
        ->name('peminjaman.kembali');

    Route::get('/bukti/{id}',
        [PeminjamanController::class, 'bukti'])
        ->name('user.bukti');

    /*
    |--------------------------------------------------------------------------
    | KOLEKSI
    |--------------------------------------------------------------------------
    */
    Route::get('/koleksi', [KoleksiController::class, 'index'])
        ->name('koleksi.index');

    Route::post('/koleksi/{book}', [KoleksiController::class, 'store'])
        ->name('koleksi.store');

    Route::delete('/koleksi/{book}', [KoleksiController::class, 'destroy'])
        ->name('koleksi.destroy');

    /*
    |--------------------------------------------------------------------------
    | FAVORIT
    |--------------------------------------------------------------------------
    */
    Route::get('/favorit', [\App\Http\Controllers\FavoritController::class, 'index'])
        ->name('favorit.index');

    Route::post('/favorit/{book}', [\App\Http\Controllers\FavoritController::class, 'store'])
        ->name('favorit.store');

    Route::delete('/favorit/{book}', [\App\Http\Controllers\FavoritController::class, 'destroy'])
        ->name('favorit.destroy');

    Route::get('/favorit/check/{book}', [\App\Http\Controllers\FavoritController::class, 'check'])
        ->name('favorit.check');
});