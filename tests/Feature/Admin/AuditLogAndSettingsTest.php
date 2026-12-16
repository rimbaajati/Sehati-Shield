<?php

use App\Models\AuditLog;
use App\Models\Consent;
use App\Models\Setting;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('audit log page is read only and exposes no delete route', function () {
    $admin = User::factory()->admin()->create();
    AuditLog::query()->create([
        'actor_id' => $admin->id,
        'actor_username' => $admin->username,
        'action' => 'export.download',
        'context' => ['jenis' => 'peserta'],
    ]);

    // Log kini menjadi tab di halaman Pengaturan.
    $this->actingAs($admin)
        ->get('/admin/pengaturan')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Settings/Edit')
            ->has('logs.data', 1)
            ->where('logs.data.0.aksi', 'export.download')
        );

    // Rute lama tetap hidup sebagai pengalihan, bukan halaman terpisah.
    $this->actingAs($admin)
        ->get('/admin/log')
        ->assertRedirect(route('admin.settings.edit'));

    // Tidak ada rute hapus/ubah untuk log: hanya GET pada seluruh koleksi rute.
    $mutating = collect(app('router')->getRoutes()->getRoutes())
        ->filter(fn ($route) => str_starts_with($route->uri(), 'admin/log'))
        ->reject(fn ($route) => in_array('GET', $route->methods(), true))
        ->values();

    expect($mutating)->toHaveCount(0);
});

test('audit log filter narrows results', function () {
    $admin = User::factory()->admin()->create();

    foreach (['export.download', 'participant.delete', 'export.download'] as $action) {
        AuditLog::query()->create(['actor_username' => $admin->username, 'action' => $action]);
    }

    $this->actingAs($admin)
        ->get('/admin/pengaturan?log_action=export.download')
        ->assertInertia(fn (Assert $page) => $page->has('logs.data', 2));
});

test('settings page shows effective defaults when nothing is stored', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/pengaturan')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Settings/Edit')
            ->where('settings.modules_sequential', true)
            ->whereType('settings.tts_hint_limit', 'integer')
            ->whereType('instrumentVersion', 'string')
        );
});

test('admin can update settings and the change is audited', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put('/admin/pengaturan', [
            'modules_sequential' => false,
            'tts_hint_limit' => 5,
            'tts_passing_percent' => 80,
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect(Setting::bool(Setting::KEY_MODULES_SEQUENTIAL, true))->toBeFalse()
        ->and(Setting::int(Setting::KEY_TTS_HINT_LIMIT, 3))->toBe(5);

    $log = AuditLog::query()->where('action', 'setting.update')->first();

    expect($log)->not->toBeNull()
        ->and($log->context['tts_hint_limit'])->toBe(5);
});

test('settings validation rejects out of range hint limits', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put('/admin/pengaturan', [
            'modules_sequential' => true,
            'tts_hint_limit' => 99,
            'tts_passing_percent' => 80,
        ])
        ->assertSessionHasErrors('tts_hint_limit');
});

test('consent page separates recorded consent from unfinished participants', function () {
    $admin = User::factory()->admin()->create();

    $recorded = User::factory()->create();
    Consent::factory()->create(['user_id' => $recorded->id, 'parental_consent_status' => 'tercatat']);

    User::factory()->create();

    $this->actingAs($admin)
        ->get('/admin/persetujuan')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Consents/Index')
            ->has('consents.data', 1)
            ->where('withoutConsent', 1)
        );
});
