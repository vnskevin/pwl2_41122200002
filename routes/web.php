<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);

require __DIR__.'/auth.php';

use App\Http\Controllers\DashboardController;

Route::get('/home_admin', [DashboardController::class, 'index'])->middleware('auth');

use App\Http\Controllers\ProfilController;

Route::get('/profil', [ProfilController::class, 'index'])->middleware('auth');

Route::get('/visi_misi', function () {
    return view('profil.visi_misi');
});

Route::get('/struktur_organisasi', function () {
    return view('profil.struktur_organisasi');
});

use App\Http\Controllers\PendaftaranController;

Route::get('/pendaftaran', [PendaftaranController::class, 'index']);

Route::get('/alur_pendaftaran', function () {
    return view('pendaftaran.alur_pendaftaran');
});

Route::get('/tata_cara_pembayaran', function () {
    return view('pendaftaran.tata_cara_pembayaran');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/form_pendaftaran/{skema}', [PendaftaranController::class, 'show'])->name('form_pendaftaran');
    Route::post('/form_pendaftaran', [PendaftaranController::class, 'store'])->name('form_pendaftaran_store');
});

Route::get('/pendaftaran/sukses/{id}', function ($id) {
    $pendaftaran = \App\Models\Pendaftaran::with('peserta')
                    ->where('id_pendaftaran', $id)
                    ->firstOrFail();
    return view('pendaftaran.pendaftaran_sukses', compact('pendaftaran'));
})->name('pendaftaran_sukses');

use App\Http\Controllers\AdminPendaftaranController;
 
Route::middleware(['auth'])->group(function () {
    Route::get('/kelola_pendaftaran', [AdminPendaftaranController::class, 'index'])->name('admin.pendaftaran.index');
    Route::get('/kelola_pendaftaran/{nim}/edit', [AdminPendaftaranController::class, 'edit'])->name('admin.pendaftaran.edit');
    Route::put('/kelola_pendaftaran/{nim}', [AdminPendaftaranController::class, 'update'])->name('admin.pendaftaran.update');
    Route::delete('/kelola_pendaftaran/{nim}', [AdminPendaftaranController::class, 'destroy'])->name('admin.pendaftaran.destroy');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/pendaftaran', [AdminPendaftaranController::class, 'index'])
        ->name('pendaftaran.index');
});

use App\Http\Controllers\AdminUserController;
 
Route::middleware(['auth'])->group(function () {
 
    Route::get('/user', [AdminUserController::class, 'index'])->name('admin.user.index');
    Route::get('/user/create', [AdminUserController::class, 'create'])->name('admin.user.create');
    Route::post('/user', [AdminUserController::class, 'store'])->name('admin.user.store');
    Route::get('/user/{id}/edit', [AdminUserController::class, 'edit'])->name('admin.user.edit');
    Route::put('/user/{id}', [AdminUserController::class, 'update'])->name('admin.user.update');
    Route::delete('/user/{id}', [AdminUserController::class, 'destroy'])->name('admin.user.destroy');
 
});

use App\Http\Controllers\SkemaController;

Route::get('/skema', [SkemaController::class, 'index'])->name('skema');

use App\Http\Controllers\JadwalUjiController;

Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/jadwal_uji', [JadwalUjiController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal_uji', [JadwalUjiController::class, 'store'])->name('jadwal.store');
});

use App\Http\Controllers\JadwalUjiPesertaController;

Route::get('/jadwal_uji', [JadwalUjiPesertaController::class, 'index']);