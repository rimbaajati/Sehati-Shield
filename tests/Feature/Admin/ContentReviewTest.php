<?php

use App\Models\Assessment;
use App\Models\Consent;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ContentSeeder::class);
});

test('content pages render for admin with answer keys visible', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/konten/modul')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Content/Modules/Index')
            ->has('modules', 5)
        );

    $this->actingAs($admin)
        ->get('/admin/konten/instrumen')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Content/Instruments/Index')
            ->has('items')
            ->where('instrumentVersion', config('sehati.instrument_version'))
        );

    $this->actingAs($admin)
        ->get('/admin/konten/tts')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Content/Tts/Index')
            ->has('words', 20)
            ->where('layout.valid', true)
        );
});

test('module detail exposes quiz answer keys to admin', function () {
    $admin = User::factory()->admin()->create();
    $module = Module::query()->orderBy('module_number')->first();

    $this->actingAs($admin)
        ->get("/admin/konten/modul/{$module->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Content/Modules/Show')
            ->has('cards')
            ->has('questions')
        );
});

test('participant still never receives quiz answer keys', function () {
    $participant = User::factory()->create();
    Consent::factory()->create(['user_id' => $participant->id]);
    Assessment::factory()->create(['user_id' => $participant->id, 'type' => 'pre', 'status' => 'submitted', 'total_score' => 60, 'average_score' => 3.0]);
    ModuleProgress::factory()->create(['user_id' => $participant->id, 'module_number' => 1, 'furthest_card' => 3]);

    $response = $this->actingAs($participant)->get('/belajar/1');

    $response->assertOk();
    expect($response->getContent())->not->toContain('correct_index');
});
