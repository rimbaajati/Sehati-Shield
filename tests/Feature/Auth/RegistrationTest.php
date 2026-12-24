<?php

use App\Models\SchoolClass;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('registration screen can be rendered without email field', function () {
    $response = $this->get(route('register'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/Register'));
});

test('new participant can register with nickname and password without email and gets 3-digit username', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Nadia',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ]);

    $user = User::query()->where('name', 'Nadia')->first();

    expect($user)->not->toBeNull()
        ->and($user->username)->toMatch('/^Nadia\d{3}$/')
        ->and($user->role)->toBe(User::ROLE_PESERTA)
        ->and($user->email)->toBeNull()
        ->and($user->class_id)->toBeNull();

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('consent.show'));

    $consentPage = $this->get(route('consent.show'));
    $consentPage->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Consent')
            ->where('auth.user.username', $user->username)
        );
});

test('registration links optional valid class code and rejects invalid class code', function () {
    $teacher = User::factory()->guru()->create();
    $schoolClass = SchoolClass::factory()->create([
        'class_code' => 'KELAS01',
        'teacher_id' => $teacher->id,
    ]);

    $invalid = $this->post(route('register.store'), [
        'name' => 'Sinta',
        'class_code' => 'TIDAKADA',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ]);
    $invalid->assertSessionHasErrors('class_code');

    $valid = $this->post(route('register.store'), [
        'name' => 'Sinta',
        'class_code' => 'kelas01',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ]);

    $valid->assertRedirect(route('consent.show'));

    $user = User::query()->where('name', 'Sinta')->first();
    expect($user?->class_id)->toBe($schoolClass->id);
});

test('registration validates nickname format and minimum 8 character password', function () {
    $badNickname = $this->post(route('register.store'), [
        'name' => '<script>alert(1)</script>',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ]);
    $badNickname->assertSessionHasErrors('name');

    $shortPassword = $this->post(route('register.store'), [
        'name' => 'Rina',
        'password' => 'pendek',
        'password_confirmation' => 'pendek',
    ]);
    $shortPassword->assertSessionHasErrors('password');
});

test('registration retries on username collision and still generates unique username', function () {
    for ($i = 0; $i < 10; $i++) {
        User::factory()->create([
            'name' => 'Test',
            'username' => 'Test00'.$i,
        ]);
    }

    $response = $this->post(route('register.store'), [
        'name' => 'Test',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ]);

    $response->assertRedirect(route('consent.show'));
    expect(User::query()->where('name', 'Test')->count())->toBe(11);
});

test('registration supports grade 7 to 9 class codes including spaced and alias inputs', function () {
    $teacher = User::factory()->guru()->create();
    $kelas7 = SchoolClass::factory()->create([
        'name' => 'Kelas VII',
        'class_code' => 'KELAS7',
        'teacher_id' => $teacher->id,
    ]);
    $kelas9 = SchoolClass::factory()->create([
        'name' => 'Kelas IX',
        'class_code' => 'KELAS9',
        'teacher_id' => $teacher->id,
    ]);

    $this->post(route('register.store'), [
        'name' => 'Alya',
        'class_code' => 'kls 7',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ])->assertRedirect(route('consent.show'));

    $this->post(route('logout'));

    $this->post(route('register.store'), [
        'name' => 'Dina',
        'class_code' => '7',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ])->assertRedirect(route('consent.show'));

    $this->post(route('logout'));

    $this->post(route('register.store'), [
        'name' => 'Rara',
        'class_code' => 'kelas 9',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ])->assertRedirect(route('consent.show'));

    expect(User::query()->where('name', 'Alya')->first()?->class_id)->toBe($kelas7->id)
        ->and(User::query()->where('name', 'Dina')->first()?->class_id)->toBe($kelas7->id)
        ->and(User::query()->where('name', 'Rara')->first()?->class_id)->toBe($kelas9->id);
});
