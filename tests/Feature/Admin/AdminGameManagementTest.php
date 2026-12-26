<?php

use App\Http\Controllers\GameController;
use App\Models\AuditLog;
use App\Models\Consent;
use App\Models\MiniGameItem;
use App\Models\Setting;
use App\Models\User;
use App\Services\CrosswordService;
use Database\Seeders\ContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

test('admin can view /admin/game with settings, tts summary, and seeded mini-game items without leaking participant usernames', function () {
    $this->seed(ContentSeeder::class);

    $admin = User::factory()->admin()->create();
    User::factory()->create(['username' => 'PesertaRahasia99']);

    $response = $this->actingAs($admin)->get('/admin/game');

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Game/Index')
            ->where('settings.tts_module_duration_seconds', 180)
            ->where('settings.tts_full_duration_seconds', 600)
            ->where('settings.game_crossword_full_enabled', true)
            ->where('settings.game_myth_fact_enabled', true)
            ->where('overview.ttsWordsTotal', 20)
            ->where('overview.ttsFactsTotal', 3)
            ->has('ttsModules', 6)
            ->has('items.myth_fact', 8)
            ->has('items.memory_match', 6)
            ->has('items.healthy_shield', 8)
        );

    expect($response->getContent())->not->toContain('PesertaRahasia99');
});

test('non-admin users cannot mutate /admin/game settings or items', function () {
    $this->seed(ContentSeeder::class);
    $item = MiniGameItem::query()->firstOrFail();

    foreach ([User::factory()->create(), User::factory()->guru()->create()] as $actor) {
        $this->actingAs($actor)->put('/admin/game/pengaturan', [])->assertForbidden();
        $this->actingAs($actor)->post('/admin/game/item', [])->assertForbidden();
        $this->actingAs($actor)->patch("/admin/game/item/{$item->id}", [])->assertForbidden();
        $this->actingAs($actor)->delete("/admin/game/item/{$item->id}")->assertForbidden();
    }
});

test('admin can update game rules, full duration, and enable/disable arenas', function () {
    $this->seed(ContentSeeder::class);
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();
    Consent::factory()->create(['user_id' => $participant->id]);

    $this->actingAs($admin)
        ->put('/admin/game/pengaturan', [
            Setting::KEY_TTS_MODULE_DURATION_SECONDS => 120,
            Setting::KEY_TTS_FULL_DURATION_SECONDS => 900,
            Setting::KEY_TTS_HINT_LIMIT => 5,
            Setting::KEY_TTS_PASSING_PERCENT => 70,
            Setting::KEY_GAME_CROSSWORD_FULL_ENABLED => false,
            Setting::KEY_GAME_MYTH_FACT_ENABLED => false,
            Setting::KEY_GAME_MEMORY_MATCH_ENABLED => true,
            Setting::KEY_GAME_HEALTHY_SHIELD_ENABLED => true,
        ])
        ->assertRedirect();

    $crossword = app(CrosswordService::class);
    expect($crossword->durationSeconds(1))->toBe(120)
        ->and($crossword->durationSeconds(0))->toBe(900)
        ->and($crossword->hintLimit())->toBe(5)
        ->and($crossword->passingPercent(1))->toBe(70);

    // Arena yang dinonaktifkan Admin menolak peserta dengan aman.
    $this->actingAs($participant)
        ->get('/game/mitos-fakta')
        ->assertRedirect(route('game.index'));

    $this->actingAs($participant)
        ->postJson('/game/'.GameController::TYPE_MYTH_FACT.'/selesai', [
            'score' => 5,
            'total' => 8,
        ])
        ->assertForbidden();

    $this->actingAs($participant)
        ->get('/game/crossword')
        ->assertRedirect(route('game.index'));

    $this->actingAs($participant)
        ->get('/game/cocokkan-kartu')
        ->assertOk();

    expect(AuditLog::query()->where('action', 'game.settings.update')->exists())->toBeTrue();
});

test('admin can create, update, deactivate, and delete mini-game items reflected on participant pages', function () {
    $this->seed(ContentSeeder::class);
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();
    Consent::factory()->create(['user_id' => $participant->id]);

    // Tambah pernyataan baru pada Mitos vs Fakta.
    $this->actingAs($admin)
        ->post('/admin/game/item', [
            'game_type' => MiniGameItem::TYPE_MYTH_FACT,
            'sort_order' => 9,
            'prompt' => 'Vaksin HPV dianjurkan bagi remaja sesuai jadwal dokter.',
            'answer_bool' => true,
            'secondary_text' => 'Fakta! Pemberian sesuai usia anjuran membentuk antibodi lebih optimal.',
            'category' => 'Vaksinasi HPV',
            'is_active' => true,
        ])
        ->assertRedirect();

    $created = MiniGameItem::query()
        ->where('game_type', MiniGameItem::TYPE_MYTH_FACT)
        ->where('sort_order', 9)
        ->firstOrFail();

    $this->actingAs($participant)
        ->get('/game/mitos-fakta')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('items', 9));

    // Nonaktifkan item tersebut lalu pastikan peserta kembali hanya melihat 8 item aktif.
    $this->actingAs($admin)
        ->patch("/admin/game/item/{$created->id}", [
            'game_type' => MiniGameItem::TYPE_MYTH_FACT,
            'sort_order' => 9,
            'prompt' => 'Vaksin HPV dianjurkan sejak remaja.',
            'answer_bool' => true,
            'secondary_text' => 'Fakta diperbarui.',
            'category' => 'Vaksinasi',
            'is_active' => false,
        ])
        ->assertRedirect();

    $this->actingAs($participant)
        ->get('/game/mitos-fakta')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('items', 8));

    $this->actingAs($admin)
        ->delete("/admin/game/item/{$created->id}")
        ->assertRedirect();

    expect(MiniGameItem::query()->whereKey($created->id)->exists())->toBeFalse()
        ->and(AuditLog::query()->where('action', 'game.item.create')->exists())->toBeTrue()
        ->and(AuditLog::query()->where('action', 'game.item.update')->exists())->toBeTrue()
        ->and(AuditLog::query()->where('action', 'game.item.delete')->exists())->toBeTrue();
});
