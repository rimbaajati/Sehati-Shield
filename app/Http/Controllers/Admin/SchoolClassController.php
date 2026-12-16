<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSchoolClassRequest;
use App\Http\Requests\Admin\UpdateSchoolClassRequest;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\Admin\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SchoolClassController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(Request $request): Response
    {
        $classes = SchoolClass::query()
            ->with('teacher:id,username,name')
            ->withCount('students')
            ->orderBy('name')
            ->get()
            ->map(fn (SchoolClass $class) => [
                'id' => $class->id,
                'name' => $class->name,
                'class_code' => $class->class_code,
                'teacher' => $class->teacher?->username,
                'teacher_id' => $class->teacher_id,
                'jumlah_peserta' => $class->students_count,
            ]);

        return Inertia::render('Admin/Classes/Index', [
            'classes' => $classes,
            'teachers' => User::query()
                ->where('role', User::ROLE_GURU)
                ->orderBy('username')
                ->get(['id', 'username', 'name']),
            'can' => [
                'create' => $request->user()->can('create', SchoolClass::class),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorize('create', SchoolClass::class);

        return $this->index($request);
    }

    public function store(StoreSchoolClassRequest $request): RedirectResponse
    {
        $this->authorize('create', SchoolClass::class);

        $class = SchoolClass::query()->create($request->validated());

        $this->auditLogger->record('class.create', $class, [
            'class_code' => $class->class_code,
            'name' => $class->name,
        ]);

        return redirect()->route('admin.classes.index')
            ->with('status', "Kelas {$class->name} berhasil dibuat.");
    }

    public function edit(Request $request, SchoolClass $class): Response
    {
        $this->authorize('update', $class);

        return $this->index($request);
    }

    public function update(UpdateSchoolClassRequest $request, SchoolClass $class): RedirectResponse
    {
        $this->authorize('update', $class);

        $class->update($request->validated());

        $this->auditLogger->record('class.update', $class, [
            'class_code' => $class->class_code,
            'name' => $class->name,
        ]);

        return redirect()->route('admin.classes.index')
            ->with('status', "Kelas {$class->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, SchoolClass $class): RedirectResponse
    {
        $this->authorize('delete', $class);

        $name = $class->name;

        // users.class_id memakai nullOnDelete(): akun peserta tidak ikut terhapus.
        $class->delete();

        $this->auditLogger->record('class.delete', null, ['name' => $name]);

        return redirect()->route('admin.classes.index')
            ->with('status', "Kelas {$name} dihapus. Akun peserta tetap aman.");
    }
}
