<x-guest-layout>
    <div class="mb-10">
        <h1 class="text-2xl font-semibold text-slate-900">Buat Akun Baru</h1>
        <p class="mt-2 text-sm font-medium tracking-wide text-slate-600">Mulai setup ERP accounting Anda dengan akun administrator pertama.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <x-auth.device-key-field />

        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@perusahaan.id" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Buat kata sandi" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-8 flex flex-col items-center justify-between gap-4 sm:flex-row">
            <a class="text-sm font-semibold text-slate-600 transition hover:text-blue-600" href="{{ route('login') }}">
                {{ __('Sudah punya akun?') }}
            </a>

            <x-primary-button class="w-full sm:w-auto">
                {{ __('Daftarkan Akun') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
