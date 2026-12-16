<?php

use App\Models\AuditLog;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('admin profile page renders own account data', function () {
    $admin = User::factory()->admin()->create(['username' => 'adminUtama', 'name' => 'Admin Utama']);

    $this->actingAs($admin)
        ->get('/admin/profil')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Profile/Edit')
            ->where('account.username', 'adminUtama')
            ->where('account.role', 'admin')
            ->where('stats.aktivitas', 0)
        );
});

test('admin can update own display name without changing username', function () {
    $admin = User::factory()->admin()->create(['username' => 'adminUtama', 'name' => 'Lama']);

    $this->actingAs($admin)
        ->patch('/admin/profil', ['name' => 'Admin Baru'])
        ->assertRedirect(route('admin.profile.edit'))
        ->assertSessionHas('status');

    $admin->refresh();

    expect($admin->name)->toBe('Admin Baru')
        ->and($admin->username)->toBe('adminUtama');
});

test('admin cannot change own role through the profile form', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch('/admin/profil', ['name' => 'Coba', 'role' => 'peserta'])
        ->assertRedirect();

    expect($admin->fresh()->role)->toBe(User::ROLE_ADMIN);
});

test('display name validation rejects symbols and short names', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch('/admin/profil', ['name' => '<script>'])
        ->assertSessionHasErrors('name');

    $this->actingAs($admin)
        ->patch('/admin/profil', ['name' => 'A'])
        ->assertSessionHasErrors('name');
});

test('admin profile counts own audit entries', function () {
    $admin = User::factory()->admin()->create();

    AuditLog::query()->create([
        'actor_id' => $admin->id,
        'actor_username' => $admin->username,
        'action' => 'export.download',
    ]);

    $this->actingAs($admin)
        ->get('/admin/profil')
        ->assertInertia(fn (Assert $page) => $page
            ->where('stats.aktivitas', 1)
            ->whereType('account.last_audit', 'string')
        );
});

test('deleting own admin account requires the current password', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete('/admin/profil', ['password' => 'salah-sekali'])
        ->assertSessionHasErrors('password');

    expect(User::query()->whereKey($admin->id)->exists())->toBeTrue();
});

test('admin can delete own account with the correct password', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete('/admin/profil', ['password' => 'password123'])
        ->assertRedirect(route('home'));

    expect(User::query()->whereKey($admin->id)->exists())->toBeFalse()
        ->and(auth()->check())->toBeFalse();
});

test('participants and teachers cannot reach the admin profile routes', function () {
    $participant = User::factory()->create();
    $teacher = User::factory()->guru()->create();

    foreach ([$participant, $teacher] as $staff) {
        $this->actingAs($staff)->get('/admin/profil')->assertForbidden();
        $this->actingAs($staff)->patch('/admin/profil', ['name' => 'Coba'])->assertForbidden();
        $this->actingAs($staff)->delete('/admin/profil', ['password' => 'password123'])->assertForbidden();
    }
});
