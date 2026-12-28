<?php

namespace App\Http\Middleware;

use App\Interfaces\Services\LoginSessionServiceInterface;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveLoginSession
{
    public function __construct(
        private readonly LoginSessionServiceInterface $loginSessionService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $deviceKey = $request->session()->get('device_key');
        $sessionId = $request->session()->getId();

        if (! is_string($deviceKey) || ! $this->loginSessionService->validateAndRefresh($user, $sessionId, $deviceKey)) {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => __('Sesi login Anda sudah tidak aktif. Silakan masuk kembali.'),
                ]);
        }

        return $next($request);
    }
}
