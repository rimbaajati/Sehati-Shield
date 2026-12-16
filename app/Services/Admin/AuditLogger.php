<?php

namespace App\Services\Admin;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    /**
     * Menulis satu baris jejak audit. Tidak pernah mencatat kata sandi atau isi jawaban.
     *
     * @param  array<string, mixed>  $context
     */
    public function record(string $action, ?Model $subject = null, array $context = [], ?User $actor = null): AuditLog
    {
        /** @var User|null $actor */
        $actor ??= Auth::user();

        /** @var Request|null $request */
        $request = app()->bound('request') ? app('request') : null;

        return AuditLog::query()->create([
            'actor_id' => $actor?->id,
            'actor_username' => $actor?->username,
            'action' => $action,
            'subject_type' => $subject !== null ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'context' => $context === [] ? null : $context,
            'ip_address' => $request?->ip(),
        ]);
    }
}
