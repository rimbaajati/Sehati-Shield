<?php

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AuditLog;
use App\Models\Consent;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('participant list searches by username and nickname', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->create(['username' => 'nadia048', 'name' => 'Nadia']);
    User::factory()->create(['username' => 'bima123', 'name' => 'Bima']);

    $this->actingAs($admin)
        ->get('/admin/peserta?q=nadia')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Participants/Index')
            ->has('participants.data', 1)
            ->where('participants.data.0.username', 'nadia048')
        );
});

test('participant list never includes teachers or admins', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->guru()->create();
    User::factory()->create();

    $this->actingAs($admin)
        ->get('/admin/peserta')
        ->assertInertia(fn (Assert $page) => $page->has('participants.data', 1));
});

test('participant detail refuses non participant accounts', function () {
    $admin = User::factory()->admin()->create();
    $teacher = User::factory()->guru()->create();

    $this->actingAs($admin)->get("/admin/peserta/{$teacher->id}")->assertNotFound();
});

test('participant detail exposes the same progress source as the participant pages', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();
    Consent::factory()->create(['user_id' => $participant->id]);
    Assessment::factory()->create([
        'user_id' => $participant->id, 'type' => 'pre', 'status' => 'submitted',
        'total_score' => 80, 'average_score' => 3.48, 'submitted_at' => now(),
    ]);

    $this->actingAs($admin)
        ->get("/admin/peserta/{$participant->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Participants/Show')
            ->where('assessments.pre.total', 80)
            ->where('journey.pretestTerkirim', true)
            ->where('participant.kode', 'P-'.str_pad((string) $participant->id, 4, '0', STR_PAD_LEFT))
        );
});

test('admin can reset a participant password and the action is audited without the password', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();

    $this->actingAs($admin)
        ->post("/admin/peserta/{$participant->id}/reset-kata-sandi", [
            'password' => 'sandiBaru123',
            'password_confirmation' => 'sandiBaru123',
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect(Hash::check('sandiBaru123', $participant->fresh()->password))->toBeTrue();

    $log = AuditLog::query()->where('action', 'participant.password_reset')->first();

    expect($log)->not->toBeNull()
        ->and(json_encode($log->context))->not->toContain('sandiBaru123');
});

test('password reset requires confirmation and minimum length', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();
    $original = $participant->password;

    $this->actingAs($admin)
        ->post("/admin/peserta/{$participant->id}/reset-kata-sandi", [
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])
        ->assertSessionHasErrors('password');

    expect($participant->fresh()->password)->toBe($original);
});

test('deleting a participant removes every related row and writes an audit entry', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();
    $class = SchoolClass::factory()->create(['teacher_id' => User::factory()->guru()->create()->id]);

    $consent = Consent::factory()->create(['user_id' => $participant->id]);
    $assessment = Assessment::factory()->create(['user_id' => $participant->id, 'type' => 'pre']);
    $answer = AssessmentAnswer::factory()->create(['assessment_id' => $assessment->id, 'item_number' => 1, 'value' => 3]);
    $progress = ModuleProgress::factory()->create(['user_id' => $participant->id, 'module_number' => 1]);
    $quiz = QuizAttempt::factory()->create(['user_id' => $participant->id, 'module_number' => 1]);
    $game = GameProgress::factory()->create(['user_id' => $participant->id, 'game_type' => 'crossword']);

    $this->actingAs($admin)
        ->delete("/admin/peserta/{$participant->id}", ['reason' => 'Permintaan peserta'])
        ->assertRedirect(route('admin.participants.index'));

    expect(User::query()->whereKey($participant->id)->exists())->toBeFalse()
        ->and(Consent::query()->whereKey($consent->id)->exists())->toBeFalse()
        ->and(Assessment::query()->whereKey($assessment->id)->exists())->toBeFalse()
        ->and(AssessmentAnswer::query()->whereKey($answer->id)->exists())->toBeFalse()
        ->and(ModuleProgress::query()->whereKey($progress->id)->exists())->toBeFalse()
        ->and(QuizAttempt::query()->whereKey($quiz->id)->exists())->toBeFalse()
        ->and(GameProgress::query()->whereKey($game->id)->exists())->toBeFalse();

    expect(AuditLog::query()->where('action', 'participant.delete')->exists())->toBeTrue();

    // Kelas tidak ikut terhapus oleh penghapusan akun.
    expect(SchoolClass::query()->whereKey($class->id)->exists())->toBeTrue();
});

test('admin cannot delete another admin account through the participant endpoint', function () {
    $admin = User::factory()->admin()->create();
    $other = User::factory()->admin()->create();

    $this->actingAs($admin)->delete("/admin/peserta/{$other->id}")->assertNotFound();

    expect(User::query()->whereKey($other->id)->exists())->toBeTrue();
});
