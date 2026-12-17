<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsentRequest;
use App\Models\Consent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConsentController extends Controller
{
    /**
     * Display the consent page with placeholder consent text.
     */
    public function show(Request $request): Response
    {
        $user = $request->user();
        $latestConsent = $user->latestConsent;

        return Inertia::render('Consent', [
            'textVersion' => Consent::CURRENT_TEXT_VERSION,
            'hasConsent' => $user->hasRecordedConsent(),
            'latestConsent' => $latestConsent ? [
                'text_version' => $latestConsent->text_version,
                'parental_consent_status' => $latestConsent->parental_consent_status,
                'consented_at' => $latestConsent->consented_at?->toISOString(),
            ] : null,
        ]);
    }

    /**
     * Record the user's consent with version and timestamp.
     */
    public function store(StoreConsentRequest $request): RedirectResponse
    {
        $user = $request->user();
        $history = $request->validated('hpv_vaccination_history');

        if (is_string($history) && $history !== '') {
            $user->hpv_vaccination_history = $history;
            $user->save();
        }

        if (! $user->hasRecordedConsent()) {
            Consent::create([
                'user_id' => $user->id,
                'text_version' => Consent::CURRENT_TEXT_VERSION,
                'parental_consent_status' => Consent::PARENTAL_BELUM_DITENTUKAN,
                'consented_at' => now(),
            ]);
        }

        return redirect()->route('beranda');
    }
}
