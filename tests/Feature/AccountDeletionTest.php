<?php

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\Consent;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('account deletion requires correct password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('rahasia123'),
    ]);
    Consent::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->delete(route('profile.destroy'), [
        'password' => 'kata-sandi-salah',
    ]);

    $response->assertSessionHasErrors('password');
    expect(User::find($user->id))->not->toBeNull();
});

test('account deletion cascades all user data without affecting other users', function () {
    $userA = User::factory()->create([
        'password' => Hash::make('rahasia123'),
    ]);
    $userB = User::factory()->create([
        'password' => Hash::make('rahasia123'),
    ]);

    foreach ([$userA, $userB] as $user) {
        Consent::factory()->create(['user_id' => $user->id]);

        $assessment = Assessment::factory()->create([
            'user_id' => $user->id,
            'type' => 'pre',
        ]);
        AssessmentAnswer::factory()->create([
            'assessment_id' => $assessment->id,
            'item_number' => 1,
            'value' => 4,
        ]);

        ModuleProgress::factory()->create([
            'user_id' => $user->id,
            'module_number' => 1,
        ]);
        QuizAttempt::factory()->create([
            'user_id' => $user->id,
            'module_number' => 1,
        ]);
        GameProgress::factory()->create([
            'user_id' => $user->id,
            'game_type' => 'crossword',
        ]);
    }

    $response = $this->actingAs($userA)->delete(route('profile.destroy'), [
        'password' => 'rahasia123',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertGuest();

    // Seluruh data Pengguna A terhapus
    expect(User::find($userA->id))->toBeNull()
        ->and(Consent::where('user_id', $userA->id)->count())->toBe(0)
        ->and(Assessment::where('user_id', $userA->id)->count())->toBe(0)
        ->and(AssessmentAnswer::whereHas('assessment', fn ($q) => $q->where('user_id', $userA->id))->count())->toBe(0)
        ->and(ModuleProgress::where('user_id', $userA->id)->count())->toBe(0)
        ->and(QuizAttempt::where('user_id', $userA->id)->count())->toBe(0)
        ->and(GameProgress::where('user_id', $userA->id)->count())->toBe(0);

    // Data Pengguna B tetap utuh
    expect(User::find($userB->id))->not->toBeNull()
        ->and(Consent::where('user_id', $userB->id)->count())->toBe(1)
        ->and(Assessment::where('user_id', $userB->id)->count())->toBe(1)
        ->and(AssessmentAnswer::whereHas('assessment', fn ($q) => $q->where('user_id', $userB->id))->count())->toBe(1)
        ->and(ModuleProgress::where('user_id', $userB->id)->count())->toBe(1)
        ->and(QuizAttempt::where('user_id', $userB->id)->count())->toBe(1)
        ->and(GameProgress::where('user_id', $userB->id)->count())->toBe(1);
});

test('deleting a class sets student class_id to null without deleting student accounts', function () {
    $teacher = User::factory()->guru()->create();
    $schoolClass = SchoolClass::factory()->create([
        'teacher_id' => $teacher->id,
    ]);
    $student = User::factory()->create([
        'class_id' => $schoolClass->id,
    ]);

    $schoolClass->delete();
    $student->refresh();

    expect(User::find($student->id))->not->toBeNull()
        ->and($student->class_id)->toBeNull();
});
