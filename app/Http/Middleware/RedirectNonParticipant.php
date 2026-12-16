<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectNonParticipant
{
    /**
     * Peserta tetap di Beranda; guru/admin diarahkan ke panel masing-masing.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && ! $user->isParticipant()) {
            $target = $user->isAdmin() ? 'admin.dashboard' : 'beranda';

            return redirect()->route($target);
        }

        return $next($request);
    }
}
