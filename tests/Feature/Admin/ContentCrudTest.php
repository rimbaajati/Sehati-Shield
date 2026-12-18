<?php

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentItem;
use App\Models\AuditLog;
use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\ModuleProgress;
use App\Models\QuizQuestion;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\ContentSeeder;

beforeEach(function () {
    $this->seed(ContentSeeder::class);
});

test('non-admin users cannot mutate content or questionnaire endpoints', function () {
    $participant = User::factory()->create();
    $teacher = User::factory()->guru()->create();

    foreach ([$participant, $teacher] as $user) {
        $this->actingAs($user)->post('/admin/konten/modul', [])->assertForbidden();
        $this->actingAs($user)->post('/admin/konten/instrumen', [])->assertForbidden();
        $this->actingAs($user)->patch('/admin/konten/instrumen/versi', [])->assertForbidden();
        $this->actingAs($user)->post('/admin/konten/tts/kata', [])->assertForbidden();
        $this->actingAs($user)->post('/admin/konten/tts/fakta', [])->assertForbidden();
    }
});

test('admin can crud modules, module cards, and quiz questions with progress protection', function () {
    $admin = User::factory()->admin()->create();

    // Create module 7
    $this->actingAs($admin)->post('/admin/konten/modul', [
        'module_number' => 7,
        'title' => 'Modul Baru Uji',
        'description' => 'Ringkasan modul baru.',
        'estimated_minutes' => 7,
    ])->assertRedirect();

    $module = Module::query()->where('module_number', 7)->firstOrFail();
    expect($module->title)->toBe('Modul Baru Uji')
        ->and(AuditLog::query()->where('action', 'content.module.create')->exists())->toBeTrue();

    // Update module 7
    $this->actingAs($admin)->patch("/admin/konten/modul/{$module->id}", [
        'module_number' => 7,
        'title' => 'Modul Baru Direvisi',
        'description' => 'Deskripsi revisi.',
        'estimated_minutes' => 8,
    ])->assertRedirect();
    expect($module->fresh()->title)->toBe('Modul Baru Direvisi');

    // Create, update, delete card
    $this->actingAs($admin)->post("/admin/konten/modul/{$module->id}/kartu", [
        'card_number' => 1,
        'title' => 'Kartu Pertama',
        'body' => 'Isi materi kartu pertama.',
        'key_points' => "Poin A\nPoin B",
    ])->assertRedirect();

    $card = ModuleCard::query()->where('module_id', $module->id)->firstOrFail();
    expect($card->key_points)->toBe(['Poin A', 'Poin B']);

    $this->actingAs($admin)->patch("/admin/konten/kartu/{$card->id}", [
        'card_number' => 1,
        'title' => 'Kartu Pertama Revisi',
        'body' => 'Isi revisi.',
        'key_points' => ['Poin C'],
    ])->assertRedirect();
    expect($card->fresh()->title)->toBe('Kartu Pertama Revisi');

    $this->actingAs($admin)->delete("/admin/konten/kartu/{$card->id}")->assertRedirect();
    expect(ModuleCard::query()->whereKey($card->id)->exists())->toBeFalse();

    // Create, update, delete quiz question
    $this->actingAs($admin)->post("/admin/konten/modul/{$module->id}/kuis", [
        'question_number' => 1,
        'question' => 'Pertanyaan uji?',
        'options' => ['Benar', 'Salah 1', 'Salah 2', 'Salah 3'],
        'correct_index' => 0,
        'explanation' => 'Penjelasan benar.',
    ])->assertRedirect();

    $question = QuizQuestion::query()->where('module_id', $module->id)->firstOrFail();
    $this->actingAs($admin)->patch("/admin/konten/kuis/{$question->id}", [
        'question_number' => 1,
        'question' => 'Pertanyaan uji revisi?',
        'options' => ['Salah', 'Benar', 'Salah 2', 'Salah 3'],
        'correct_index' => 1,
        'explanation' => 'Penjelasan revisi.',
    ])->assertRedirect();
    expect($question->fresh()->correct_index)->toBe(1);

    $this->actingAs($admin)->delete("/admin/konten/kuis/{$question->id}")->assertRedirect();
    expect(QuizQuestion::query()->whereKey($question->id)->exists())->toBeFalse();

    // Block deleting module that has participant progress
    $module1 = Module::query()->where('module_number', 1)->firstOrFail();
    $participant = User::factory()->create();
    ModuleProgress::factory()->create([
        'user_id' => $participant->id,
        'module_number' => 1,
    ]);
    $this->actingAs($admin)
        ->delete("/admin/konten/modul/{$module1->id}")
        ->assertSessionHasErrors('deletion');

    // Unused module 7 can be deleted
    $this->actingAs($admin)->delete("/admin/konten/modul/{$module->id}")->assertRedirect();
    expect(Module::query()->whereKey($module->id)->exists())->toBeFalse();
});

test('admin can crud questionnaire items and bump version while protecting answered items', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();

    $assessment = Assessment::factory()->create([
        'user_id' => $participant->id,
        'type' => 'pre',
        'status' => 'submitted',
    ]);
    AssessmentAnswer::factory()->create([
        'assessment_id' => $assessment->id,
        'item_number' => 1,
        'value' => 4,
    ]);

    // Item 1 with existing answers cannot be deleted
    $item1 = AssessmentItem::query()->where('item_number', 1)->firstOrFail();
    $this->actingAs($admin)
        ->delete("/admin/konten/instrumen/{$item1->id}")
        ->assertSessionHasErrors('deletion');

    // Create new item #24
    $this->actingAs($admin)->post('/admin/konten/instrumen', [
        'item_number' => 24,
        'statement' => 'Saya yakin memahami manfaat vaksinasi HPV.',
        'is_reverse' => true,
    ])->assertRedirect();

    $item24 = AssessmentItem::query()->where('item_number', 24)->firstOrFail();
    expect($item24->is_reverse)->toBeTrue();

    // Update item #24
    $this->actingAs($admin)->patch("/admin/konten/instrumen/{$item24->id}", [
        'item_number' => 24,
        'statement' => 'Pernyataan revisi butir 24.',
        'is_reverse' => false,
    ])->assertRedirect();
    expect($item24->fresh()->statement)->toBe('Pernyataan revisi butir 24.')
        ->and($item24->fresh()->is_reverse)->toBeFalse();

    // Delete unanswered item #24
    $this->actingAs($admin)->delete("/admin/konten/instrumen/{$item24->id}")->assertRedirect();
    expect(AssessmentItem::query()->whereKey($item24->id)->exists())->toBeFalse();

    // Update active instrument version
    $this->actingAs($admin)->patch('/admin/konten/instrumen/versi', [
        'instrument_version' => 'lismidiati-2022-v2',
    ])->assertRedirect();
    expect(Setting::str(Setting::KEY_INSTRUMENT_VERSION))->toBe('lismidiati-2022-v2');
});

test('admin can crud crossword words with layout validation and crossword facts', function () {
    $admin = User::factory()->admin()->create();

    // Update existing word clue cleanly
    $word = CrosswordWord::query()->where('module_number', 1)->orderBy('number')->firstOrFail();
    $this->actingAs($admin)->patch("/admin/konten/tts/kata/{$word->id}", [
        'module_number' => $word->module_number,
        'direction' => $word->direction,
        'answer' => $word->answer,
        'row' => $word->row,
        'col' => $word->col,
        'clue' => 'Petunjuk baru yang lebih jelas.',
    ])->assertRedirect();

    expect(CrosswordWord::query()->where('module_number', 1)->where('answer', $word->answer)->firstOrFail()->clue)
        ->toBe('Petunjuk baru yang lebih jelas.');

    // Invalid crossing letter is rejected cleanly without modifying DB
    $this->actingAs($admin)->post('/admin/konten/tts/kata', [
        'module_number' => 1,
        'direction' => 'menurun',
        'answer' => 'ZZZZZ',
        'row' => 0,
        'col' => 0,
        'clue' => 'Harus ditolak karena bertabrakan huruf.',
    ])->assertSessionHasErrors('answer');

    // Create and delete valid intersecting CrosswordWord in module 1 (intersects SERVIKS at row 6, col 7 = 'S')
    $this->actingAs($admin)->post('/admin/konten/tts/kata', [
        'module_number' => 1,
        'direction' => 'mendatar',
        'answer' => 'SEHAT',
        'row' => 6,
        'col' => 7,
        'clue' => 'Kondisi tubuh bugar dan terhindar dari penyakit.',
    ])->assertRedirect();

    $sehat = CrosswordWord::query()->where('module_number', 1)->where('answer', 'SEHAT')->firstOrFail();
    $this->actingAs($admin)->delete("/admin/konten/tts/kata/{$sehat->id}")->assertRedirect();
    expect(CrosswordWord::query()->where('module_number', 1)->where('answer', 'SEHAT')->exists())->toBeFalse();

    // Create, update, delete CrosswordFact
    $this->actingAs($admin)->post('/admin/konten/tts/fakta', [
        'urutan' => 4,
        'teks' => 'Fakta edukatif keempat.',
    ])->assertRedirect();

    $fact = CrosswordFact::query()->where('urutan', 4)->firstOrFail();
    $this->actingAs($admin)->patch("/admin/konten/tts/fakta/{$fact->id}", [
        'urutan' => 4,
        'teks' => 'Fakta edukatif keempat revisi.',
    ])->assertRedirect();
    expect($fact->fresh()->teks)->toBe('Fakta edukatif keempat revisi.');

    $this->actingAs($admin)->delete("/admin/konten/tts/fakta/{$fact->id}")->assertRedirect();
    expect(CrosswordFact::query()->whereKey($fact->id)->exists())->toBeFalse();
});
