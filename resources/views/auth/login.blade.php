<x-guest-layout>
    <div class="mb-10">
        <h1 class="text-2xl font-semibold text-slate-900">Selamat Datang Kembali</h1>
        <p class="mt-2 text-sm font-medium tracking-wide text-slate-600">Masuk ke workspace keuangan perusahaan Anda.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-input-error :messages="$errors->get('email')" class="mb-4" />

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <x-auth.device-key-field />

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@perusahaan.id" />
        </div>

        <div class="mt-5" x-data="{ showPassword: false }">
            <div class="mb-2 flex items-center justify-between">
                <x-input-label for="password" value="Kata Sandi" class="mb-0" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-blue-600 transition hover:underline" href="{{ route('password.request') }}">
                        {{ __('Lupa kata sandi?') }}
                    </a>
                @endif
            </div>
            <div class="relative">
                <x-text-input id="password"
                              name="password" class="pr-20"
                              x-bind:type="showPassword ? 'text' : 'password'"
                              required
                              autocomplete="current-password"
                              placeholder="Masukkan kata sandi" />
                <button type="button"
                        x-on:click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 flex items-center px-4 text-xs font-semibold text-slate-400 transition hover:text-slate-900">
                    <span x-text="showPassword ? 'Hide' : 'Show'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-5">
            <label for="remember_me" class="inline-flex items-center gap-3 text-sm font-medium text-slate-600">
                <input id="remember_me" type="checkbox" class="h-5 w-5 rounded border-0 bg-ink text-blue-600 focus:ring-2 focus:ring-blue-500/20" name="remember">
                <span>{{ __('Ingat saya di perangkat ini') }}</span>
            </label>
        </div>

        <div class="mt-8 flex flex-col items-center justify-between gap-4 sm:flex-row">
            <a class="text-sm font-semibold text-slate-600 transition hover:text-blue-600" href="{{ route('register') }}">
                {{ __('Buat akun baru') }}
            </a>
            <x-primary-button class="w-full sm:w-auto">
                {{ __('Masuk ke Akun') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
