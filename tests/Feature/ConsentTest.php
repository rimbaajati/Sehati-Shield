<?php

use App\Models\Consent;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('unconsented participant is blocked from beranda and profile and redirected to consent', function () {
    $user = User::factory()->create([
        'role' => User::ROLE_PESERTA,
    ]);

    $this->actingAs($user)
        ->get(route('beranda'))
        ->assertRedirect(route('consent.show'));

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertRedirect(route('consent.show'));
});

test('unconsented participant can still open consent page, privacy policy, and log out', function () {
    $user = User::factory()->create([
        'role' => User::ROLE_PESERTA,
        'username' => 'Tari099',
    ]);

    $this->actingAs($user)
        ->get(route('consent.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Consent')
            ->where('textVersion', Consent::CURRENT_TEXT_VERSION)
            ->where('hasConsent', false)
            ->where('auth.user.username', 'Tari099')
        );

    $this->actingAs($user)
        ->get(route('privacy.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('PrivacyPolicy'));

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect('/');

    $this->assertGuest();
});

test('guest can read privacy policy', function () {
    $this->get(route('privacy.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('PrivacyPolicy'));
});

test('participant must check agreement checkbox before submitting consent', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('consent.store'), ['agreed' => false])
        ->assertSessionHasErrors('agreed');

    expect($user->consents()->count())->toBe(0);
});

test('consent stores text version and timestamp and unlocks beranda and profile', function () {
    $user = User::factory()->create([
        'username' => 'Dewi312',
    ]);

    $response = $this->actingAs($user)->post(route('consent.store'), [
        'agreed' => true,
    ]);

    $response->assertRedirect(route('beranda'));

    $consent = Consent::query()->where('user_id', $user->id)->first();

    expect($consent)->not->toBeNull()
        ->and($consent->text_version)->toBe(Consent::CURRENT_TEXT_VERSION)
        ->and($consent->parental_consent_status)->toBe(Consent::PARENTAL_BELUM_DITENTUKAN)
        ->and($consent->consented_at)->not->toBeNull();

    $this->actingAs($user)
        ->get(route('beranda'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Beranda')
            ->where('auth.user.username', 'Dewi312')
        );

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Profile'));
});
