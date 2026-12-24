<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Services\Admin\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Pengelolaan kelas milik guru yang sedang masuk (dibatasi SchoolClassPolicy).
 */
class SchoolClassController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(Request $request): Response
    {
        $teacher = $request->user();

        $classes = SchoolClass::query()
            ->where('teacher_id', $teacher->id)
            ->withCount('students')
            ->orderBy('name')
            ->get()
            ->map(fn (SchoolClass $class): array => [
                'id' => $class->id,
                'name' => $class->name,
                'class_code' => $class->class_code,
                'jumlah_peserta' => $class->students_count,
            ])
            ->all();

        return Inertia::render('Guru/Classes/Index', [
            'classes' => $classes,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', SchoolClass::class);

        $normalizedCode = SchoolClass::normalizeCodeInput((string) $request->input('class_code', ''));
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'class_code' => $normalizedCode ?? $this->generateUniqueCode(),
        ]);

        /** @var array{name: string, class_code: string} $validated */
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'class_code' => ['required', 'string', 'min:1', 'max:32', 'regex:/^[A-Z0-9-]+$/', Rule::unique('classes', 'class_code')],
            ],
            [
                'name.required' => 'Nama kelas wajib diisi.',
                'name.max' => 'Nama kelas maksimal 100 karakter.',
                'class_code.regex' => 'Kode kelas hanya boleh berisi huruf, angka, dan tanda hubung.',
                'class_code.unique' => 'Kode kelas sudah dipakai kelas lain.',
                'class_code.min' => 'Kode kelas minimal 1 karakter.',
            ],
        );

        $class = SchoolClass::query()->create([
            'name' => $validated['name'],
            'class_code' => $validated['class_code'],
            'teacher_id' => $request->user()->id,
        ]);

        $this->auditLogger->record('class.create', $class, [
            'cakupan' => 'guru',
            'class_code' => $class->class_code,
            'name' => $class->name,
        ]);

        return redirect()->route('guru.classes.index')
            ->with('status', "Kelas {$class->name} ({$class->class_code}) berhasil dibuat.");
    }

    public function update(Request $request, SchoolClass $class): RedirectResponse
    {
        $this->authorize('update', $class);

        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'class_code' => SchoolClass::normalizeCodeInput((string) $request->input('class_code', '')) ?? '',
        ]);

        /** @var array{name: string, class_code: string} $validated */
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'class_code' => [
                    'required', 'string', 'min:1', 'max:32', 'regex:/^[A-Z0-9-]+$/',
                    Rule::unique('classes', 'class_code')->ignore($class),
                ],
            ],
            [
                'name.required' => 'Nama kelas wajib diisi.',
                'name.max' => 'Nama kelas maksimal 100 karakter.',
                'class_code.required' => 'Kode kelas wajib diisi.',
                'class_code.regex' => 'Kode kelas hanya boleh berisi huruf, angka, dan tanda hubung.',
                'class_code.unique' => 'Kode kelas sudah dipakai kelas lain.',
                'class_code.min' => 'Kode kelas minimal 1 karakter.',
            ],
        );

        $class->update($validated);

        $this->auditLogger->record('class.update', $class, [
            'cakupan' => 'guru',
            'class_code' => $class->class_code,
            'name' => $class->name,
        ]);

        return redirect()->route('guru.classes.index')
            ->with('status', "Kelas {$class->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, SchoolClass $class): RedirectResponse
    {
        $this->authorize('delete', $class);

        $name = $class->name;

        // users.class_id memakai nullOnDelete(): akun peserta tidak ikut terhapus.
        $class->delete();

        $this->auditLogger->record('class.delete', null, [
            'cakupan' => 'guru',
            'name' => $name,
        ]);

        return redirect()->route('guru.classes.index')
            ->with('status', "Kelas {$name} dihapus. Akun peserta tetap aman.");
    }

    private function generateUniqueCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        for ($attempt = 0; $attempt < 30; $attempt++) {
            $suffix = '';
            for ($i = 0; $i < 5; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $candidate = 'KLS'.$suffix;

            if (! SchoolClass::query()->where('class_code', $candidate)->exists()) {
                return $candidate;
            }
        }

        return 'KLS'.Str::upper(Str::random(6));
    }
}
