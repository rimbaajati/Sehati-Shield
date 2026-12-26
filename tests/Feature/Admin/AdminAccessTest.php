<?php

use App\Models\SchoolClass;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * Daftar seluruh rute panel admin. Setiap rute baru wajib ditambahkan di sini
 * agar peserta dan guru selalu diuji mendapat 403.
 *
 * @return list<array{0: string, 1: string}>
 */
function adminGetRoutes(): array
{
    return [
        ['get', '/admin'],
        ['get', '/admin/peserta'],
        ['get', '/admin/kelas'],
        ['get', '/admin/rekap'],
        ['get', '/admin/ekspor'],
        ['get', '/admin/persetujuan'],
        ['get', '/admin/log'],
        ['get', '/admin/pengaturan'],
        ['get', '/admin/game'],
        ['get', '/admin/profil'],
        ['get', '/admin/konten/modul'],
        ['get', '/admin/konten/kuis'],
        ['get', '/admin/konten/instrumen'],
        ['get', '/admin/konten/tts'],
    ];
}

test('guests are redirected to login from every admin route', function () {
    foreach (adminGetRoutes() as [$method, $uri]) {
        $this->{$method}($uri)->assertRedirect(route('login'));
    }
});

test('participants receive 403 on every admin route', function () {
    $participant = User::factory()->create();

    foreach (adminGetRoutes() as [$method, $uri]) {
        $this->actingAs($participant)->{$method}($uri)->assertForbidden();
    }
});

test('teachers receive 403 on every admin route', function () {
    $teacher = User::factory()->guru()->create();

    foreach (adminGetRoutes() as [$method, $uri]) {
        $this->actingAs($teacher)->{$method}($uri)->assertForbidden();
    }
});

test('teacher cannot reach admin detail routes nor mutate through them', function () {
    $teacher = User::factory()->guru()->create();
    $participant = User::factory()->create();
    $class = SchoolClass::factory()->create(['teacher_id' => $teacher->id]);

    $this->actingAs($teacher)->get("/admin/peserta/{$participant->id}")->assertForbidden();
    $this->actingAs($teacher)->post("/admin/peserta/{$participant->id}/reset-kata-sandi", [
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ])->assertForbidden();
    $this->actingAs($teacher)->delete("/admin/peserta/{$participant->id}")->assertForbidden();
    $this->actingAs($teacher)->post('/admin/kelas', [])->assertForbidden();
    $this->actingAs($teacher)->patch("/admin/kelas/{$class->id}", [])->assertForbidden();
    $this->actingAs($teacher)->delete("/admin/kelas/{$class->id}")->assertForbidden();
    $this->actingAs($teacher)->get('/admin/ekspor/peserta')->assertForbidden();

    expect(User::query()->whereKey($participant->id)->exists())->toBeTrue()
        ->and(SchoolClass::query()->whereKey($class->id)->exists())->toBeTrue();
});

test('admin sees the dashboard with aggregate props only', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->count(3)->create();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Dashboard')
            ->where('overview.totalPeserta', 3)
            ->whereType('funnel', 'array')
            ->whereType('selfEfficacy', 'array')
            ->whereType('perModule', 'array')
            ->has('admin.nav', 8)
            ->where('admin.nav.0.key', 'dashboard')
            ->where('admin.nav.6.key', 'game')
            ->where('journey', null)
        );
});

test('admin page props never expose participant identifiers on the dashboard', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->create(['username' => 'Rahasia777']);

    $response = $this->actingAs($admin)->get('/admin');

    $response->assertOk();
    expect($response->getContent())->not->toContain('Rahasia777');
});
