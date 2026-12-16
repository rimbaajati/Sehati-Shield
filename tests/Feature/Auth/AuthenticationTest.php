<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Inertia\Testing\AssertableInertia as Assert;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/Login'));
});

test('users can authenticate using username without email (case-insensitive)', function () {
    $user = User::factory()->create([
        'username' => 'Nadia048',
        'email' => null,
        'password' => Hash::make('rahasia123'),
    ]);

    $response = $this->post(route('login.store'), [
        'username' => 'nadia048',
        'password' => 'rahasia123',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('beranda'));
});

test('users cannot authenticate with wrong password', function () {
    User::factory()->create([
        'username' => 'Nadia048',
        'password' => Hash::make('rahasia123'),
    ]);

    $response = $this->post(route('login.store'), [
        'username' => 'Nadia048',
        'password' => 'salah-banget',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('username');
});

test('login rate limiting blocks excessive attempts', function () {
    $user = User::factory()->create([
        'username' => 'Nadia048',
        'password' => Hash::make('rahasia123'),
    ]);

    $throttleKey = 'nadia048|127.0.0.1';
    RateLimiter::clear($throttleKey);

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'salah-banget',
        ]);
    }

    $blockedResponse = $this->post(route('login.store'), [
        'username' => $user->username,
        'password' => 'rahasia123',
    ]);

    $this->assertGuest();
    expect($blockedResponse->getStatusCode())->toBe(429);
});

test('users can log out via keluar route', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $this->assertGuest();
    $response->assertRedirect('/');
});

test('artisan command resets password for a user by username', function () {
    $user = User::factory()->create([
        'username' => 'Nadia048',
        'password' => Hash::make('lama12345'),
    ]);

    $this->artisan('sehati:reset-password', [
        'username' => 'nadia048',
        'password' => 'baru12345',
    ])->assertSuccessful();

    $user->refresh();
    expect(Hash::check('baru12345', $user->password))->toBeTrue();

    $this->artisan('sehati:reset-password', [
        'username' => 'TidakAda999',
        'password' => 'baru12345',
    ])->assertFailed();

    $this->artisan('sehati:reset-password', [
        'username' => 'Nadia048',
        'password' => 'pendek',
    ])->assertFailed();
});
