<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Interfaces\Services\LoginSessionServiceInterface;
use App\Interfaces\Services\UserRegistrationServiceInterface;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(
        private readonly LoginSessionServiceInterface $loginSessionService,
        private readonly UserRegistrationServiceInterface $userRegistrationService,
    ) {}

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(RegisterUserRequest $request): RedirectResponse
    {
        $user = $this->userRegistrationService->register($request->validated());

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('device_key', $request->deviceKey());

        $this->loginSessionService->startSession(
            $user,
            $request->deviceKey(),
            $request->session()->getId(),
            $request->userAgent(),
        );

        return redirect(route('dashboard', absolute: false));
    }
}
