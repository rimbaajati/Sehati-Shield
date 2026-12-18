<?php

use App\Http\Controllers\GameController;
use App\Models\Consent;
use App\Models\GameProgress;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

test('participant can open game hub and all mini-games', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get('/game')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Game/Index')
            ->where('ttsSummary.totalModules', 6)
            ->has('stats.myth_fact')
            ->has('stats.memory_match')
            ->has('stats.healthy_shield')
        );

    $this->actingAs($user)
        ->get('/game/mitos-fakta')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Game/MythFact')
            ->has('items', 8)
        );

    $this->actingAs($user)
        ->get('/game/cocokkan-kartu')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Game/MemoryMatch')
            ->has('pairs', 6)
        );

    $this->actingAs($user)
        ->get('/game/perisai-sehat')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Game/HealthyShield')
            ->has('items', 8)
        );
});

test('participant mini-game completion persists best score and fewest moves without affecting crossword progress', function () {
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->postJson('/game/'.GameController::TYPE_MYTH_FACT.'/selesai', [
            'score' => 6,
            'total' => 8,
        ])
        ->assertOk()
        ->assertJson([
            'completed' => true,
            'bestScore' => 6,
            'total' => 8,
            'plays' => 1,
        ]);

    // Skor lebih rendah tidak menurunkan rekor terbaik, namun jumlah main bertambah.
    $this->actingAs($user)
        ->postJson('/game/'.GameController::TYPE_MYTH_FACT.'/selesai', [
            'score' => 4,
            'total' => 8,
        ])
        ->assertOk()
        ->assertJson([
            'bestScore' => 6,
            'plays' => 2,
        ]);

    $this->actingAs($user)
        ->postJson('/game/'.GameController::TYPE_MEMORY_MATCH.'/selesai', [
            'score' => 6,
            'total' => 6,
            'moves' => 12,
        ])
        ->assertOk()
        ->assertJson([
            'completed' => true,
            'bestMoves' => 12,
            'plays' => 1,
        ]);

    $this->actingAs($user)
        ->postJson('/game/'.GameController::TYPE_MEMORY_MATCH.'/selesai', [
            'score' => 6,
            'total' => 6,
            'moves' => 9,
        ])
        ->assertOk()
        ->assertJson([
            'bestMoves' => 9,
            'plays' => 2,
        ]);

    expect(GameProgress::query()->where('user_id', $user->id)->where('game_type', 'crossword')->exists())
        ->toBeFalse();
});

test('staff cannot access participant game routes and unknown game types return 404', function () {
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->postJson('/game/tidak-ada/selesai', ['score' => 1, 'total' => 1])
        ->assertNotFound();

    foreach ([User::factory()->guru()->create(), User::factory()->admin()->create()] as $staff) {
        $this->actingAs($staff)->get('/game')->assertRedirect(route('beranda'));
        $this->actingAs($staff)
            ->postJson('/game/'.GameController::TYPE_MYTH_FACT.'/selesai', ['score' => 1, 'total' => 1])
            ->assertForbidden();
    }
});
