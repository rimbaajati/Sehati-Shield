<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileDeleteRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Show the user's profile and account deletion page.
     */
    public function edit(Request $request): Response
    {
        $user = $request->user();
        $user->loadMissing(['schoolClass', 'latestConsent']);

        return Inertia::render('Profile', [
            'className' => $user->schoolClass?->name,
            'canJoinClass' => $user->isParticipant() && $user->class_id === null,
            'latestConsent' => $user->latestConsent ? [
                'text_version' => $user->latestConsent->text_version,
                'parental_consent_status' => $user->latestConsent->parental_consent_status,
                'consented_at' => $user->latestConsent->consented_at?->toISOString(),
            ] : null,
        ]);
    }

    /**
     * Update the user's nickname.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        $classCode = $validated['class_code'] ?? null;
        unset($validated['class_code']);

        $user->fill($validated);

        if ($classCode !== null && $user->isParticipant() && $user->class_id === null) {
            $classId = SchoolClass::query()
                ->where('class_code', $classCode)
                ->value('id');

            if ($classId !== null) {
                $user->class_id = (int) $classId;
            }
        }

        $user->save();

        return to_route('profile.edit')->with('status', 'Profil akun berhasil diperbarui.');
    }

    /**
     * Delete the user's account and cascade delete all associated user data.
     */
    public function destroy(ProfileDeleteRequest $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();

        DB::transaction(function () use ($user): void {
            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('status', 'Akun dan seluruh data belajarmu sudah dihapus permanen.');
    }
}
