<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureConsent
{
    /**
     * Allow unconsented participants only on consent, privacy policy, and logout routes.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isParticipant()) {
            return $next($request);
        }

        $user->loadMissing('consents');
        $request->attributes->set('_sehati_consents_loaded_'.$user->id, true);

        if ($user->hasRecordedConsent()) {
            return $next($request);
        }

        if ($request->routeIs('consent.show', 'consent.store', 'privacy.show', 'logout')) {
            return $next($request);
        }

        return redirect()->route('consent.show');
    }
}
