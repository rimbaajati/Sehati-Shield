<?php

use App\Models\Assessment;
use App\Models\Consent;
use App\Models\SchoolClass;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @return list<array{0: string, 1: string}>
 */
function guruGetRoutes(): array
{
    return [
        ['get', '/guru'],
        ['get', '/guru/peserta'],
        ['get', '/guru/ekspor/peserta'],
        ['get', '/guru/ekspor/rekap-kelas'],
    ];
}

test('guests are redirected to login from every teacher route', function () {
    foreach (guruGetRoutes() as [$method, $uri]) {
        $this->{$method}($uri)->assertRedirect(route('login'));
    }
});

test('participants and admins receive 403 on teacher routes', function () {
    $participant = User::factory()->create();
    $admin = User::factory()->admin()->create();

    foreach ([$participant, $admin] as $staff) {
        foreach (guruGetRoutes() as [$method, $uri]) {
            $this->actingAs($staff)->{$method}($uri)->assertForbidden();
        }
    }
});

test('teacher is redirected from beranda to the teacher dashboard', function () {
    $teacher = User::factory()->guru()->create();

    $this->actingAs($teacher)
        ->get('/beranda')
        ->assertRedirect(route('guru.dashboard'));
});

test('teacher dashboard only counts participants of their own classes', function () {
    $teacherA = User::factory()->guru()->create();
    $teacherB = User::factory()->guru()->create();

    $classA = SchoolClass::factory()->create(['teacher_id' => $teacherA->id, 'name' => 'Kelas A']);
    $classB = SchoolClass::factory()->create(['teacher_id' => $teacherB->id, 'name' => 'Kelas B']);

    User::factory()->count(2)->create(['class_id' => $classA->id]);
    User::factory()->count(3)->create(['class_id' => $classB->id]);

    $this->actingAs($teacherA)
        ->get('/guru')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Guru/Dashboard')
            ->where('overview.totalPeserta', 2)
            ->where('scopeClassIds', [$classA->id])
            ->has('perClass', 1)
            ->where('perClass.0.nama_kelas', 'Kelas A')
        );

    $this->actingAs($teacherB)
        ->get('/guru')
        ->assertInertia(fn (Assert $page) => $page
            ->where('overview.totalPeserta', 3)
            ->has('perClass', 1)
            ->where('perClass.0.nama_kelas', 'Kelas B')
        );
});

test('teacher with no class sees an empty dashboard', function () {
    $teacher = User::factory()->guru()->create();

    $this->actingAs($teacher)
        ->get('/guru')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Guru/Dashboard')
            ->where('overview.totalPeserta', 0)
            ->has('classes', 0)
        );
});

test('teacher participant list never leaks students from other classes', function () {
    $teacher = User::factory()->guru()->create();
    $other = User::factory()->guru()->create();

    $ownClass = SchoolClass::factory()->create(['teacher_id' => $teacher->id]);
    $otherClass = SchoolClass::factory()->create(['teacher_id' => $other->id]);

    $mine = User::factory()->create(['class_id' => $ownClass->id, 'username' => 'muridSaya']);
    User::factory()->create(['class_id' => $otherClass->id, 'username' => 'muridOrang']);
    User::factory()->create(['username' => 'tanpaKelas']);

    $this->actingAs($teacher)
        ->get('/guru/peserta')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Guru/Participants/Index')
            ->has('participants.data', 1)
            ->where('participants.data.0.username', 'muridSaya')
        );

    $this->actingAs($teacher)
        ->get("/guru/peserta/{$mine->id}")
        ->assertOk();
});

test('teacher cannot open a participant from another class', function () {
    $teacher = User::factory()->guru()->create();
    $other = User::factory()->guru()->create();
    $ownClass = SchoolClass::factory()->create(['teacher_id' => $teacher->id]);
    $otherClass = SchoolClass::factory()->create(['teacher_id' => $other->id]);

    $foreign = User::factory()->create(['class_id' => $otherClass->id]);
    $classless = User::factory()->create(['class_id' => null]);
    $own = User::factory()->create(['class_id' => $ownClass->id]);

    $this->actingAs($teacher)->get("/guru/peserta/{$foreign->id}")->assertForbidden();
    $this->actingAs($teacher)->get("/guru/peserta/{$classless->id}")->assertForbidden();
    $this->actingAs($teacher)->get("/guru/peserta/{$own->id}")->assertOk();
});

test('teacher cannot filter by a class they do not own', function () {
    $teacher = User::factory()->guru()->create();
    $other = User::factory()->guru()->create();
    SchoolClass::factory()->create(['teacher_id' => $teacher->id]);
    $foreign = SchoolClass::factory()->create(['teacher_id' => $other->id]);

    $this->actingAs($teacher)
        ->get("/guru/peserta?class_id={$foreign->id}")
        ->assertForbidden();
});

test('teacher detail shows aggregate scores but never per-item answers', function () {
    $teacher = User::factory()->guru()->create();
    $class = SchoolClass::factory()->create(['teacher_id' => $teacher->id]);
    $student = User::factory()->create(['class_id' => $class->id]);

    Consent::factory()->create(['user_id' => $student->id]);
    Assessment::factory()->create([
        'user_id' => $student->id, 'type' => 'pre', 'status' => 'submitted',
        'total_score' => 70, 'average_score' => 3.04, 'submitted_at' => now(),
    ]);

    $response = $this->actingAs($teacher)->get("/guru/peserta/{$student->id}");

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Guru/Participants/Show')
        ->where('assessments.pre.total', 70)
        ->missing('assessments.pre.answers')
    );

    expect($response->getContent())->not->toContain('item_number');
});
