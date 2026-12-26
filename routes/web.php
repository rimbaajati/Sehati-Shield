<?php

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\ConsentController as AdminConsentController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\ContentCrudController as AdminContentCrudController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExportController as AdminExportController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\ParticipantController as AdminParticipantController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SchoolClassController as AdminSchoolClassController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ConsentController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\ExportController as GuruExportController;
use App\Http\Controllers\Guru\ParticipantController as GuruParticipantController;
use App\Http\Controllers\Guru\SchoolClassController as GuruSchoolClassController;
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
        // Kuis modul kini berupa TTS di /tts/{no}; rute kuis pilihan ganda dihapus.
    });

    Route::get('/game', [GameController::class, 'index'])->name('game.index');
    Route::get('/game/crossword', [GameController::class, 'crossword'])->name('game.crossword');
    Route::put('/game/crossword/isi', [GameController::class, 'crosswordFill'])
        ->middleware('throttle:tts-fill')
        ->name('game.crossword.fill');
    Route::post('/game/crossword/periksa', [GameController::class, 'crosswordCheck'])
        ->middleware('throttle:tts-action')
        ->name('game.crossword.check');
    Route::post('/game/crossword/hint', [GameController::class, 'crosswordHint'])
        ->middleware('throttle:tts-action')
        ->name('game.crossword.hint');
    Route::post('/game/crossword/ungkap', [GameController::class, 'crosswordReveal'])
        ->middleware('throttle:tts-action')
        ->name('game.crossword.reveal');
    Route::post('/game/crossword/ulangi', [GameController::class, 'crosswordReset'])
        ->middleware('throttle:tts-action')
        ->name('game.crossword.reset');
    Route::get('/game/mitos-fakta', [GameController::class, 'mythFact'])->name('game.myth-fact');
    Route::get('/game/cocokkan-kartu', [GameController::class, 'memoryMatch'])->name('game.memory-match');
    Route::get('/game/perisai-sehat', [GameController::class, 'healthyShield'])->name('game.healthy-shield');
    Route::post('/game/{gameType}/selesai', [GameController::class, 'complete'])->name('game.complete');

    Route::get('/tts', [TtsController::class, 'index'])->name('tts.index');
    Route::get('/tts/{no}', [TtsController::class, 'show'])->name('tts.show');

    // Kuis TTS per modul: ikut gerbang modul, dinilai penuh di server.
    Route::middleware('journey:modul')->group(function () {
        Route::put('/tts/{no}/isi', [TtsController::class, 'fill'])
            ->middleware('throttle:tts-fill')
            ->name('tts.fill');
        Route::post('/tts/{no}/periksa', [TtsController::class, 'check'])
            ->middleware('throttle:tts-action')
            ->name('tts.check');
        Route::post('/tts/{no}/hint', [TtsController::class, 'hint'])
            ->middleware('throttle:tts-action')
            ->name('tts.hint');
        Route::post('/tts/{no}/ungkap', [TtsController::class, 'reveal'])
            ->middleware('throttle:tts-action')
            ->name('tts.reveal');
        Route::post('/tts/{no}/ulangi', [TtsController::class, 'reset'])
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

/*
|--------------------------------------------------------------------------
| Area Guru
|--------------------------------------------------------------------------
| Guru hanya melihat data agregat kelas yang ia ajar (PRD D-03). Batas data
| ditegakkan lewat GuruScope di setiap controller, bukan hanya di tampilan.
*/
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/', [GuruDashboardController::class, 'index'])->name('dashboard');
    Route::get('/kelas', [GuruSchoolClassController::class, 'index'])->name('classes.index');
    Route::post('/kelas', [GuruSchoolClassController::class, 'store'])->name('classes.store');
    Route::patch('/kelas/{class}', [GuruSchoolClassController::class, 'update'])->name('classes.update');
    Route::delete('/kelas/{class}', [GuruSchoolClassController::class, 'destroy'])->name('classes.destroy');
    Route::get('/peserta', [GuruParticipantController::class, 'index'])->name('participants.index');
    Route::get('/peserta/{user}', [GuruParticipantController::class, 'show'])->name('participants.show');
    Route::post('/peserta/{user}/reset-kata-sandi', [GuruParticipantController::class, 'resetPassword'])
        ->middleware('throttle:admin-password-reset')
        ->name('participants.password');
    Route::get('/ekspor/{jenis}', [GuruExportController::class, 'download'])
        ->whereIn('jenis', ['peserta', 'kuis', 'tts', 'rekap-kelas'])
        ->middleware('throttle:admin-export')
        ->name('exports.download');
});

/*
|--------------------------------------------------------------------------
| Panel Admin
|--------------------------------------------------------------------------
| Seluruh rute di bawah ini hanya untuk peran admin (middleware role:admin).
| Guru dan peserta menerima 403 - data agregat guru dibangun terpisah
| karena bentuk datanya berbeda (PRD D-03).
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/peserta', [AdminParticipantController::class, 'index'])->name('participants.index');
    Route::get('/peserta/{user}', [AdminParticipantController::class, 'show'])->name('participants.show');
    Route::post('/peserta/{user}/reset-kata-sandi', [AdminParticipantController::class, 'resetPassword'])
        ->middleware('throttle:admin-password-reset')
        ->name('participants.password');
    Route::delete('/peserta/{user}', [AdminParticipantController::class, 'destroy'])
        ->name('participants.destroy');

    Route::get('/kelas', [AdminSchoolClassController::class, 'index'])->name('classes.index');
    Route::post('/kelas', [AdminSchoolClassController::class, 'store'])->name('classes.store');
    Route::patch('/kelas/{class}', [AdminSchoolClassController::class, 'update'])->name('classes.update');
    Route::delete('/kelas/{class}', [AdminSchoolClassController::class, 'destroy'])->name('classes.destroy');

    Route::get('/rekap', [AdminReportController::class, 'index'])->name('reports.index');

    Route::get('/ekspor', [AdminExportController::class, 'index'])->name('exports.index');
    Route::get('/ekspor-word', [AdminExportController::class, 'downloadWord'])
        ->middleware('throttle:admin-export')
        ->name('exports.word');
    Route::get('/ekspor/{jenis}', [AdminExportController::class, 'download'])
        ->whereIn('jenis', ['peserta', 'responden', 'butir', 'kuis', 'tts', 'rekap-kelas'])
        ->middleware('throttle:admin-export')
        ->name('exports.download');

    Route::get('/persetujuan', [AdminConsentController::class, 'index'])->name('consents.index');
    Route::get('/log', [AdminAuditLogController::class, 'index'])->name('logs.index');

    Route::get('/profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [AdminProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::get('/game', [AdminGameController::class, 'index'])->name('game.index');
    Route::put('/game/pengaturan', [AdminGameController::class, 'updateSettings'])->name('game.settings.update');
    Route::post('/game/item', [AdminGameController::class, 'storeItem'])->name('game.items.store');
    Route::patch('/game/item/{item}', [AdminGameController::class, 'updateItem'])->name('game.items.update');
    Route::delete('/game/item/{item}', [AdminGameController::class, 'destroyItem'])->name('game.items.destroy');

    Route::prefix('konten')->name('content.')->group(function () {
        Route::get('/modul', [AdminContentController::class, 'modules'])->name('modules.index');
        Route::post('/modul', [AdminContentCrudController::class, 'storeModule'])->name('modules.store');
        Route::get('/modul/{module}', [AdminContentController::class, 'module'])->name('modules.show');
        Route::patch('/modul/{module}', [AdminContentCrudController::class, 'updateModule'])->name('modules.update');
        Route::delete('/modul/{module}', [AdminContentCrudController::class, 'destroyModule'])->name('modules.destroy');

        Route::post('/modul/{module}/kartu', [AdminContentCrudController::class, 'storeCard'])->name('cards.store');
        Route::patch('/kartu/{card}', [AdminContentCrudController::class, 'updateCard'])->name('cards.update');
        Route::delete('/kartu/{card}', [AdminContentCrudController::class, 'destroyCard'])->name('cards.destroy');

        Route::get('/kuis', [AdminContentController::class, 'quiz'])->name('quiz.index');
        Route::post('/modul/{module}/kuis', [AdminContentCrudController::class, 'storeQuizQuestion'])->name('quiz.store');
        Route::patch('/kuis/{question}', [AdminContentCrudController::class, 'updateQuizQuestion'])->name('quiz.update');
        Route::delete('/kuis/{question}', [AdminContentCrudController::class, 'destroyQuizQuestion'])->name('quiz.destroy');

        Route::get('/instrumen', [AdminContentController::class, 'instruments'])->name('instruments.index');
        Route::post('/instrumen', [AdminContentCrudController::class, 'storeAssessmentItem'])->name('instruments.store');
        Route::patch('/instrumen/versi', [AdminContentCrudController::class, 'updateInstrumentVersion'])->name('instruments.version');
        Route::patch('/instrumen/{item}', [AdminContentCrudController::class, 'updateAssessmentItem'])->whereNumber('item')->name('instruments.update');
        Route::delete('/instrumen/{item}', [AdminContentCrudController::class, 'destroyAssessmentItem'])->whereNumber('item')->name('instruments.destroy');

        Route::get('/tts', [AdminContentController::class, 'tts'])->name('tts.index');
        Route::post('/tts/kata', [AdminContentCrudController::class, 'storeCrosswordWord'])->name('tts.words.store');
        Route::patch('/tts/kata/{word}', [AdminContentCrudController::class, 'updateCrosswordWord'])->name('tts.words.update');
        Route::delete('/tts/kata/{word}', [AdminContentCrudController::class, 'destroyCrosswordWord'])->name('tts.words.destroy');
        Route::post('/tts/fakta', [AdminContentCrudController::class, 'storeCrosswordFact'])->name('tts.facts.store');
        Route::patch('/tts/fakta/{fact}', [AdminContentCrudController::class, 'updateCrosswordFact'])->name('tts.facts.update');
        Route::delete('/tts/fakta/{fact}', [AdminContentCrudController::class, 'destroyCrosswordFact'])->name('tts.facts.destroy');
    });
});
