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

    Route::middleware('journey:pretest')->group(function () {
        Route::get('/pretest', [AssessmentController::class, 'show'])
            ->defaults('type', 'pre')
            ->name('pretest.show');
        Route::put('/pretest/jawaban', [AssessmentController::class, 'saveAnswer'])
            ->middleware('throttle:assessment-autosave')
            ->defaults('type', 'pre')
            ->name('pretest.answer');
        Route::post('/pretest/kirim', [AssessmentController::class, 'submit'])
            ->defaults('type', 'pre')
            ->name('pretest.submit');
    });

    Route::get('/pretest/selesai', [AssessmentController::class, 'completed'])
        ->defaults('type', 'pre')
        ->name('pretest.completed');

    Route::get('/belajar', [BelajarController::class, 'index'])->name('belajar.index');
    Route::middleware('journey:modul')->group(function () {
        Route::get('/belajar/{no}', [BelajarController::class, 'show'])->name('belajar.show');
        Route::put('/belajar/{no}/posisi', [BelajarController::class, 'savePosition'])
            ->middleware('throttle:module-position')
            ->name('belajar.position');
        Route::get('/belajar/{no}/kuis', [BelajarController::class, 'quiz'])->name('belajar.quiz');
        Route::post('/belajar/{no}/kuis', [BelajarController::class, 'submitQuiz'])
            ->middleware('throttle:module-quiz-submit')
            ->name('belajar.quiz.submit');
        Route::get('/belajar/{no}/kuis/hasil', [BelajarController::class, 'quizResult'])->name('belajar.quiz.result');
    });

    Route::get('/tts', [TtsController::class, 'show'])->name('tts.show');
    Route::middleware('journey:tts')->group(function () {
        Route::put('/tts/isi', [TtsController::class, 'fill'])
            ->middleware('throttle:tts-fill')
            ->name('tts.fill');
        Route::post('/tts/periksa', [TtsController::class, 'check'])
            ->middleware('throttle:tts-action')
            ->name('tts.check');
        Route::post('/tts/hint', [TtsController::class, 'hint'])
            ->middleware('throttle:tts-action')
            ->name('tts.hint');
        Route::post('/tts/ungkap', [TtsController::class, 'reveal'])
            ->middleware('throttle:tts-action')
            ->name('tts.reveal');
        Route::post('/tts/ulangi', [TtsController::class, 'reset'])
            ->middleware('throttle:tts-action')
            ->name('tts.reset');
    });

    Route::middleware('journey:posttest')->group(function () {
        Route::get('/posttest', [AssessmentController::class, 'show'])
            ->defaults('type', 'post')
            ->name('posttest.show');
        Route::put('/posttest/jawaban', [AssessmentController::class, 'saveAnswer'])
            ->middleware('throttle:assessment-autosave')
            ->defaults('type', 'post')
            ->name('posttest.answer');
        Route::post('/posttest/kirim', [AssessmentController::class, 'submit'])
            ->defaults('type', 'post')
            ->name('posttest.submit');
    });

    Route::get('/posttest/selesai', [AssessmentController::class, 'completed'])
        ->defaults('type', 'post')
        ->name('posttest.completed');

    Route::get('/hasil', [HasilController::class, 'show'])->name('hasil.show');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
