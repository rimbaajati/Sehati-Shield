<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ConsentController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TtsController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;

Route::inertia('/', 'Welcome')->name('home');

Route::get('/kebijakan-privasi', [PrivacyController::class, 'show'])->name('privacy.show');

// Rute tampilan autentikasi berbahasa Indonesia (Fortify views=false mencegah rute bawaan yang tidak dipakai)
Route::middleware(['guest'])->group(function () {
    Route::get('/masuk', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::get('/daftar', [RegisteredUserController::class, 'create'])->name('register');
});

Route::redirect('/login', '/masuk');
Route::redirect('/register', '/daftar');

Route::middleware(['auth'])->group(function () {
    Route::get('/persetujuan', [ConsentController::class, 'show'])->name('consent.show');
    Route::post('/persetujuan', [ConsentController::class, 'store'])->name('consent.store');
});

Route::middleware(['auth', 'consent'])->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

    Route::get('/pretest', [AssessmentController::class, 'pretest'])
        ->middleware('journey:pretest')
        ->name('pretest.show');

    Route::get('/belajar', [BelajarController::class, 'index'])->name('belajar.index');
    Route::get('/belajar/{no}', [BelajarController::class, 'show'])
        ->middleware('journey:modul')
        ->name('belajar.show');

    Route::get('/tts', [TtsController::class, 'show'])->name('tts.show');

    Route::get('/posttest', [AssessmentController::class, 'posttest'])
        ->middleware('journey:posttest')
        ->name('posttest.show');

    Route::get('/hasil', [HasilController::class, 'show'])->name('hasil.show');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
