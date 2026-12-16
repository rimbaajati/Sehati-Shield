<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Symfony\Component\HttpFoundation\Response;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse([
                'username' => $request->user()?->username,
            ], 201);
        }

        return redirect()
            ->route('consent.show')
            ->with('just_registered', true)
            ->with('registered_username', $request->user()?->username);
    }
}
