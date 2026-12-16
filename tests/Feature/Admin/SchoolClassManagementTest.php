<?php

use App\Models\AuditLog;
use App\Models\SchoolClass;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('admin can create a class with a normalised unique code', function () {
    $admin = User::factory()->admin()->create();
    $teacher = User::factory()->guru()->create();

    $this->actingAs($admin)
        ->post('/admin/kelas', [
            'name' => 'Kelas VIII-B',
            'class_code' => 'sehati02',
            'teacher_id' => $teacher->id,
        ])
        ->assertRedirect(route('admin.classes.index'));

    expect(SchoolClass::query()->where('class_code', 'SEHATI02')->exists())->toBeTrue()
        ->and(AuditLog::query()->where('action', 'class.create')->exists())->toBeTrue();
});

test('duplicate class code is rejected with an Indonesian message', function () {
    $admin = User::factory()->admin()->create();
    $teacher = User::factory()->guru()->create();
    SchoolClass::factory()->create(['class_code' => 'SEHATI01', 'teacher_id' => $teacher->id]);

    $this->actingAs($admin)
        ->post('/admin/kelas', [
            'name' => 'Kelas Lain',
            'class_code' => 'SEHATI01',
            'teacher_id' => $teacher->id,
        ])
        ->assertSessionHasErrors(['class_code' => 'Kode kelas sudah dipakai kelas lain.']);
});

test('teacher owner must hold the guru role', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();

    $this->actingAs($admin)
        ->post('/admin/kelas', [
            'name' => 'Kelas Salah',
            'class_code' => 'SEHATI99',
            'teacher_id' => $participant->id,
        ])
        ->assertSessionHasErrors('teacher_id');

    expect(SchoolClass::query()->where('class_code', 'SEHATI99')->exists())->toBeFalse();
});

test('deleting a class keeps participant accounts and clears their class', function () {
    $admin = User::factory()->admin()->create();
    $class = SchoolClass::factory()->create(['teacher_id' => User::factory()->guru()->create()->id]);
    $participant = User::factory()->create(['class_id' => $class->id]);

    $this->actingAs($admin)
        ->delete("/admin/kelas/{$class->id}")
        ->assertRedirect(route('admin.classes.index'));

    expect(SchoolClass::query()->whereKey($class->id)->exists())->toBeFalse()
        ->and(User::query()->whereKey($participant->id)->exists())->toBeTrue()
        ->and(User::query()->whereKey($participant->id)->first()->class_id)->toBeNull();
});

test('class index lists teachers for the owner picker', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->guru()->create(['username' => 'guruSatu']);

    $this->actingAs($admin)
        ->get('/admin/kelas')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Classes/Index')
            ->has('teachers', 1)
        );
});
