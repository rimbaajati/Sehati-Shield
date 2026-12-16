<?php

namespace App\Http\Middleware;

use App\Services\JourneyService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureJourneyStep
{
    public function __construct(
        private readonly JourneyService $journeyService,
    ) {}

    /**
     * Menegakkan aturan kunci langkah perjalanan belajar di server.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $step): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $moduleNumber = null;
        if ($step === 'modul') {
            $routeParam = $request->route('no');
            if ($routeParam !== null) {
                $rawParam = (string) $routeParam;
                if (! ctype_digit($rawParam)) {
                    abort(404);
                }

                $moduleNumber = (int) $rawParam;
            }
        }

        $decision = $this->journeyService->authorizeStep($user, $step, $moduleNumber);

        if ($decision->allowed) {
            return $next($request);
        }

        if ($decision->statusCode === 404) {
            abort(404, $decision->reason ?? 'Halaman tidak ditemukan.');
        }

        $message = $decision->reason ?? 'Langkah ini masih terkunci.';

        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            return redirect()
                ->route($decision->redirectRoute ?? 'beranda')
                ->with('journey_lock', $message);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 403);
        }

        abort(403, $message);
    }
}
