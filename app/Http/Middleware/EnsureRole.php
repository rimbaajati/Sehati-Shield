<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Gerbang tunggal panel admin: hanya peran yang disebut eksplisit di rute yang lolos.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(401, 'Silakan masuk terlebih dahulu.');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Halaman ini khusus admin.');
        }

        return $next($request);
    }
}
