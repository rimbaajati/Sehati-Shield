<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DeleteAdminAccountRequest;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Profil akun admin: nama tampilan dan penghapusan akun sendiri.
 * Tidak ada perubahan peran di sini — peran tidak boleh diubah dari panel.
 */
class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Admin/Profile/Edit', [
            'account' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'role' => $user->role,
                'created_at' => $user->created_at?->toDateTimeString(),
                'last_audit' => $user->auditLogs()->latest('id')->first()?->created_at?->toDateTimeString(),
            ],
            'stats' => [
                'aktivitas' => $user->auditLogs()->count(),
            ],
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());
        $user->save();

        return to_route('admin.profile.edit')->with('status', 'Nama tampilan berhasil diperbarui.');
    }

    public function destroy(DeleteAdminAccountRequest $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();

        DB::transaction(function () use ($user): void {
            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Akun admin sudah dihapus.');
    }
}
