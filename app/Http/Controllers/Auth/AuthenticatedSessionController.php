<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Interfaces\Repositories\UserRepositoryInterface;
use App\Interfaces\Services\LoginSessionServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly LoginSessionServiceInterface $loginSessionService,
    ) {}

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->ensureCredentialsAreValid();
        $user = $this->userRepository->findByEmail((string) $request->string('email'));
        $this->loginSessionService->ensureLoginAllowed($user, $request->deviceKey());
        $request->authenticate();

        $request->session()->regenerate();
        $request->session()->put('device_key', $request->deviceKey());

        $this->loginSessionService->startSession(
            $request->user(),
            $request->deviceKey(),
            $request->session()->getId(),
            $request->userAgent(),
        );

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $this->loginSessionService->endSession(
            $request->user()?->id,
            $request->session()->getId(),
            $request->session()->get('device_key'),
        );

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
