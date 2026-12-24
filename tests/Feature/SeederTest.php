<?php

use App\Models\AssessmentItem;
use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\QuizQuestion;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\CrosswordLayout;
use Database\Seeders\ContentSeeder;
use Database\Seeders\ServerUserSeeder;
use Illuminate\Support\Facades\Hash;

test('content seeder creates 6 modules, 23 self-efficacy assessment items, validated crossword words, and 3 facts without placeholders', function () {
    $this->seed(ContentSeeder::class);

    expect(Module::count())->toBe(6)
        ->and(ModuleCard::count())->toBe(18)
        ->and(QuizQuestion::count())->toBe(18)
        ->and(AssessmentItem::count())->toBe(23)
        ->and(CrosswordWord::count())->toBe(20)
        ->and(CrosswordFact::count())->toBe(3);

    foreach (Module::with(['cards', 'quizQuestions'])->get() as $module) {
        expect($module->title)->not->toBeEmpty()
            ->and($module->title)->not->toContain('[PLACEHOLDER]')
            ->and($module->description)->not->toContain('[PLACEHOLDER]')
            ->and($module->cards)->toHaveCount(3)
            ->and($module->quizQuestions)->toHaveCount(3);

        foreach ($module->cards as $card) {
            expect($card->title)->not->toBeEmpty()
                ->and($card->title)->not->toContain('[PLACEHOLDER]')
                ->and($card->body)->not->toBeEmpty()
                ->and($card->body)->not->toContain('[PLACEHOLDER]');
        }

        foreach ($module->quizQuestions as $question) {
            expect($question->question)->not->toBeEmpty()
                ->and($question->question)->not->toContain('[PLACEHOLDER]')
                ->and($question->explanation)->not->toBeEmpty()
                ->and($question->explanation)->not->toContain('[PLACEHOLDER]');
        }
    }

    foreach (AssessmentItem::orderBy('item_number')->get() as $index => $item) {
        $expectedNo = $index + 1;
        expect($item->item_number)->toBe($expectedNo)
            ->and($item->statement)->not->toBeEmpty()
            ->and($item->statement)->not->toContain('[BUTIR PLACEHOLDER')
            ->and($item->is_reverse)->toBeFalse()
            ->and($item->scale_min)->toBe(1)
            ->and($item->scale_max)->toBe(5)
            ->and($item->scale_labels)->toBe(AssessmentItem::DEFAULT_SCALE_LABELS);
    }

    // TTS kini menjadi kuis tiap modul: 20 kata tersebar di 6 modul sesuai materi tiap modul (4, 4, 4, 2, 4, 2).
    $expectedCounts = [1 => 4, 2 => 4, 3 => 4, 4 => 2, 5 => 4, 6 => 2];

    for ($moduleNumber = 1; $moduleNumber <= 6; $moduleNumber++) {
        $module = Module::with('cards')->where('module_number', $moduleNumber)->firstOrFail();
        $moduleText = mb_strtolower($module->cards->map(fn ($card) => $card->body.' '.implode(' ', $card->key_points ?? []))->implode(' '));

        $words = CrosswordWord::query()
            ->where('module_number', $moduleNumber)
            ->orderBy('number')
            ->get();

        expect($words)->toHaveCount($expectedCounts[$moduleNumber]);

        foreach ($words as $word) {
            expect($word->row)->not->toBeNull()
                ->and($word->col)->not->toBeNull()
                ->and($moduleText)->toContain('**'.mb_strtolower($word->answer).'**');
        }

        $layout = CrosswordLayout::fromWords($words);
        expect($layout->rowCount())->toBeLessThanOrEqual(CrosswordLayout::MAX_ROWS)
            ->and($layout->colCount())->toBeLessThanOrEqual(CrosswordLayout::MAX_COLS)
            ->and($layout->words())->toHaveCount($expectedCounts[$moduleNumber]);
    }

    expect(CrosswordWord::query()->distinct()->pluck('answer')->count())->toBe(20);

    foreach (CrosswordFact::orderBy('urutan')->get() as $fact) {
        expect($fact->teks)->not->toBeEmpty()
            ->and($fact->teks)->not->toContain('[PLACEHOLDER]');
    }
});

test('server user seeder creates admin, guru, and peserta accounts with default server password even in production', function () {
    app()->detectEnvironment(fn (): string => 'production');

    try {
        $this->artisan('db:seed', [
            '--class' => ServerUserSeeder::class,
            '--force' => true,
        ])->assertSuccessful();

        $this->artisan('db:seed', [
            '--class' => ServerUserSeeder::class,
            '--force' => true,
        ])->assertSuccessful();
    } finally {
        app()->detectEnvironment(fn (): string => 'testing');
    }

    $admin = User::query()->where('username', 'admin')->firstOrFail();
    $guru = User::query()->where('username', 'guru')->firstOrFail();
    $peserta = User::query()->where('username', 'peserta')->firstOrFail();
    $nadia = User::query()->where('username', 'nadia')->firstOrFail();
    $schoolClass = SchoolClass::query()->where('class_code', 'SEHATI01')->firstOrFail();
    $kelas7 = SchoolClass::query()->where('class_code', 'KELAS7')->firstOrFail();
    $kelas8 = SchoolClass::query()->where('class_code', 'KELAS8')->firstOrFail();
    $kelas9 = SchoolClass::query()->where('class_code', 'KELAS9')->firstOrFail();

    expect($admin->role)->toBe(User::ROLE_ADMIN)
        ->and(Hash::check('sehatisejiwa', $admin->password))->toBeTrue()
        ->and($guru->role)->toBe(User::ROLE_GURU)
        ->and(Hash::check('sehatisejiwa', $guru->password))->toBeTrue()
        ->and($peserta->role)->toBe(User::ROLE_PESERTA)
        ->and($peserta->class_id)->toBe($schoolClass->id)
        ->and($peserta->hasRecordedConsent())->toBeTrue()
        ->and(Hash::check('sehatisejiwa', $peserta->password))->toBeTrue()
        ->and($nadia->role)->toBe(User::ROLE_PESERTA)
        ->and($nadia->class_id)->toBe($schoolClass->id)
        ->and($nadia->hasRecordedConsent())->toBeTrue()
        ->and(Hash::check('sehatisejiwa', $nadia->password))->toBeTrue()
        ->and($schoolClass->teacher_id)->toBe($guru->id)
        ->and($kelas7->teacher_id)->toBe($guru->id)
        ->and($kelas8->teacher_id)->toBe($guru->id)
        ->and($kelas9->teacher_id)->toBe($guru->id);
});
