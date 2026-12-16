<?php

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentItem;
use App\Models\Consent;
use App\Models\User;
use App\Services\JourneyService;
use Database\Seeders\ContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

test('GET pretest does not create draft, first answer lazily creates draft with instrument_version, and re-saving upserts', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('pretest.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Assessment')
            ->where('kind', 'pretest')
            ->where('status', 'new')
            ->where('firstUnansweredIndex', 0)
            ->has('items', 23)
        );

    expect(Assessment::where('user_id', $user->id)->count())->toBe(0);

    // Draft tidak dianggap terkirim oleh JourneyService
    expect(app(JourneyService::class)->forUser($user->fresh())->pretestTerkirim)->toBeFalse();

    // Simpan jawaban pertama
    $this->actingAs($user)
        ->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 2])
        ->assertOk()
        ->assertJson(['saved' => true, 'answered_count' => 1, 'total_items' => 23]);

    $assessment = Assessment::where('user_id', $user->id)->where('type', 'pre')->first();
    expect($assessment)->not->toBeNull()
        ->and($assessment->status)->toBe('draft')
        ->and($assessment->instrument_version)->toBe(config('sehati.instrument_version'))
        ->and(app(JourneyService::class)->forUser($user->fresh())->progressPercent)->toBe(0);

    // Simpan ulang butir yang sama (upsert, tidak menduplikasi baris)
    $this->actingAs($user)
        ->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 5])
        ->assertOk()
        ->assertJson(['saved' => true, 'answered_count' => 1, 'total_items' => 23]);

    expect(AssessmentAnswer::where('assessment_id', $assessment->id)->count())->toBe(1)
        ->and(AssessmentAnswer::where('assessment_id', $assessment->id)->where('item_number', 1)->value('value'))->toBe(5);
});

test('resume GET returns saved answers and first unanswered item index', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 4])->assertOk();
    $this->actingAs($user)->putJson(route('pretest.answer'), ['item_number' => 2, 'value' => 3])->assertOk();

    $this->actingAs($user)
        ->get(route('pretest.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Assessment')
            ->where('status', 'draft')
            ->where('firstUnansweredIndex', 2)
            ->where('answers.1', 4)
            ->where('answers.2', 3)
        );
});

test('answer validation rejects out-of-range, non-integer, and nonexistent items', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 0])
        ->assertUnprocessable()->assertJsonValidationErrors('value');

    $this->actingAs($user)->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 6])
        ->assertUnprocessable()->assertJsonValidationErrors('value');

    $this->actingAs($user)->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 3.5])
        ->assertUnprocessable()->assertJsonValidationErrors('value');

    $this->actingAs($user)->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 'empat'])
        ->assertUnprocessable()->assertJsonValidationErrors('value');

    $this->actingAs($user)->putJson(route('pretest.answer'), ['item_number' => 999, 'value' => 3])
        ->assertUnprocessable()->assertJsonValidationErrors('item_number');
});

test('submit rejects incomplete assessment with 422, computes score for 10 items including reverse items, and rejects second submit with 403', function () {
    AssessmentItem::query()->delete();
    for ($i = 1; $i <= 10; $i++) {
        AssessmentItem::factory()->create([
            'item_number' => $i,
            'statement' => "[BUTIR PLACEHOLDER {$i}]",
            'is_reverse' => $i <= 2,
        ]);
    }

    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    // Jawab 9 dari 10 butir
    for ($i = 1; $i <= 9; $i++) {
        $this->actingAs($user)
            ->putJson(route('pretest.answer'), ['item_number' => $i, 'value' => 4])
            ->assertOk();
    }

    // Kirim saat masih ada butir kosong -> 422 dan tetap draft
    $this->actingAs($user)
        ->post(route('pretest.submit'))
        ->assertSessionHasErrors('answers');

    $this->actingAs($user)
        ->postJson(route('pretest.submit'))
        ->assertUnprocessable();

    $assessment = Assessment::where('user_id', $user->id)->where('type', 'pre')->firstOrFail();
    expect($assessment->status)->toBe('draft')
        ->and($assessment->submitted_at)->toBeNull();

    // Jawab butir ke-10 dengan nilai 5
    $this->actingAs($user)
        ->putJson(route('pretest.answer'), ['item_number' => 10, 'value' => 5])
        ->assertOk();

    // Skor manual:
    // Butir 1..2 (reverse, nilai 4): (1+5)-4 = 2 x 2 = 4
    // Butir 3..9 (normal, nilai 4): 7 x 4 = 28
    // Butir 10 (normal, nilai 5): 5
    // Total = 37, Rata-rata = 3.70
    $this->actingAs($user)
        ->post(route('pretest.submit'))
        ->assertRedirect(route('pretest.completed'));

    $assessment->refresh();
    expect($assessment->status)->toBe('submitted')
        ->and($assessment->total_score)->toBe(37)
        ->and((float) $assessment->average_score)->toBe(3.7)
        ->and($assessment->submitted_at)->not->toBeNull();

    // Dampak ke JourneyService: 33% (1 dari 3 langkah) dan Modul 1 terbuka
    $journey = app(JourneyService::class)->forUser($user->fresh());
    expect($journey->progressPercent)->toBe(33)
        ->and($journey->pretestTerkirim)->toBeTrue()
        ->and($journey->module(1)?->status)->toBe(JourneyService::STATUS_BERJALAN);

    // Menyimpan ulang atau mengirim kedua kali ditolak 403 dan skor tidak berubah
    $this->actingAs($user)
        ->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 1])
        ->assertForbidden();

    $this->actingAs($user)
        ->postJson(route('pretest.submit'))
        ->assertForbidden();

    $assessment->refresh();
    expect($assessment->total_score)->toBe(37)
        ->and(AssessmentAnswer::where('assessment_id', $assessment->id)->where('item_number', 1)->value('value'))->toBe(4);
});

test('posttest endpoints are locked until all modules complete, then work end-to-end to 100%', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create(['username' => 'Nadia048']);
    Consent::factory()->create(['user_id' => $user->id]);

    // Sebelum kelima modul selesai, simpan jawaban & kirim posttest ditolak 403 lewat permintaan langsung
    $this->actingAs($user)
        ->putJson(route('posttest.answer'), ['item_number' => 1, 'value' => 4])
        ->assertForbidden();

    $this->actingAs($user)
        ->postJson(route('posttest.submit'))
        ->assertForbidden();

    // Simulasikan progres sampai kelima modul selesai via sehati:progres
    app()->detectEnvironment(fn () => 'local');
    try {
        $this->artisan('sehati:progres', ['username' => 'Nadia048', 'langkah' => 'modul'])
            ->assertSuccessful();
    } finally {
        app()->detectEnvironment(fn () => 'testing');
    }

    // Sekarang posttest terbuka, menggunakan butir yang sama
    $this->actingAs($user)
        ->get(route('posttest.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Assessment')
            ->where('kind', 'posttest')
            ->has('items', 23)
        );

    for ($itemNo = 1; $itemNo <= 23; $itemNo++) {
        $val = $itemNo % 2 === 1 ? 5 : 4;
        $this->actingAs($user)
            ->putJson(route('posttest.answer'), ['item_number' => $itemNo, 'value' => $val])
            ->assertOk();
    }

    $this->actingAs($user)
        ->post(route('posttest.submit'))
        ->assertRedirect(route('posttest.completed'));

    $postAssessment = Assessment::where('user_id', $user->id)->where('type', 'post')->firstOrFail();
    expect($postAssessment->status)->toBe('submitted')
        ->and($postAssessment->instrument_version)->toBe(config('sehati.instrument_version'))
        ->and($postAssessment->total_score)->toBe(104)
        ->and((float) $postAssessment->average_score)->toBe(4.52);

    $journey = app(JourneyService::class)->forUser($user->fresh());
    expect($journey->progressPercent)->toBe(100)
        ->and($journey->posttestTerkirim)->toBeTrue();
});

test('pretest cannot be accessed or submitted without consent', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('pretest.show'))
        ->assertRedirect(route('consent.show'));

    $this->actingAs($user)
        ->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 3])
        ->assertRedirect(route('consent.show'));

    $this->actingAs($user)
        ->postJson(route('pretest.submit'))
        ->assertRedirect(route('consent.show'));
});

test('completion screen is accessible only when submitted and teacher/admin are rejected on all assessment endpoints', function () {
    $this->seed(ContentSeeder::class);

    $student = User::factory()->create();
    Consent::factory()->create(['user_id' => $student->id]);

    // Belum submitted -> dialihkan kembali ke pretest
    $this->actingAs($student)
        ->get(route('pretest.completed'))
        ->assertRedirect(route('pretest.show'));

    foreach (range(1, 23) as $itemNo) {
        $this->actingAs($student)->putJson(route('pretest.answer'), ['item_number' => $itemNo, 'value' => 3])->assertOk();
    }
    $this->actingAs($student)->post(route('pretest.submit'))->assertRedirect(route('pretest.completed'));

    // Sudah submitted -> layar penutup dapat dibuka tanpa skor
    $this->actingAs($student)
        ->get(route('pretest.completed'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('AssessmentCompleted')
            ->where('kind', 'pretest')
            ->missing('total_score')
            ->missing('average_score')
        );

    // Guru & admin ditolak di endpoint asesmen
    foreach ([User::factory()->guru()->create(), User::factory()->admin()->create()] as $staff) {
        $this->actingAs($staff)->get(route('pretest.show'))->assertRedirect(route('beranda'));
        $this->actingAs($staff)->get(route('pretest.completed'))->assertRedirect(route('beranda'));
        $this->actingAs($staff)->putJson(route('pretest.answer'), ['item_number' => 1, 'value' => 3])->assertForbidden();
        $this->actingAs($staff)->postJson(route('pretest.submit'))->assertForbidden();
        $this->actingAs($staff)->get(route('posttest.show'))->assertRedirect(route('beranda'));
        $this->actingAs($staff)->putJson(route('posttest.answer'), ['item_number' => 1, 'value' => 3])->assertForbidden();
        $this->actingAs($staff)->postJson(route('posttest.submit'))->assertForbidden();
    }
});

test('user A cannot affect user B assessments or pass user_id/assessment_id from client', function () {
    $this->seed(ContentSeeder::class);

    $userA = User::factory()->create();
    $userB = User::factory()->create();
    Consent::factory()->create(['user_id' => $userA->id]);
    Consent::factory()->create(['user_id' => $userB->id]);

    $assessmentB = Assessment::factory()->create([
        'user_id' => $userB->id,
        'type' => 'pre',
        'status' => 'draft',
    ]);
    AssessmentAnswer::factory()->create([
        'assessment_id' => $assessmentB->id,
        'item_number' => 1,
        'value' => 2,
    ]);

    // User A mengirim user_id dan assessment_id milik User B -> tetap tersimpan hanya ke milik User A
    $this->actingAs($userA)
        ->putJson(route('pretest.answer'), [
            'user_id' => $userB->id,
            'assessment_id' => $assessmentB->id,
            'item_number' => 1,
            'value' => 5,
        ])
        ->assertOk();

    expect(AssessmentAnswer::where('assessment_id', $assessmentB->id)->where('item_number', 1)->value('value'))->toBe(2)
        ->and(Assessment::where('user_id', $userA->id)->where('type', 'pre')->first()?->answers()->where('item_number', 1)->value('value'))->toBe(5);
});
