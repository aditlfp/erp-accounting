<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ERP Accounting') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <main class="flex min-h-screen w-full justify-center bg-ink">
            <section class="relative z-10 flex w-full items-center justify-center max-w-xl px-6 py-10">
                <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-surface p-5 sm:p-8">
                    <a href="{{ route('login') }}" class="mb-10 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-ink">LA</div>
                        <div>
                            <p class="text-xl font-semibold text-slate-900">LedgerArchitect</p>
                            <p class="text-xs font-medium text-slate-400">ERP Accounting MVP</p>
                        </div>
                    </a>

                    {{ $slot }}

                    <div class="mt-10 border-t border-slate-200 pt-6 text-xs font-medium text-slate-400">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <p>&copy; {{ now()->year }} LedgerArchitect Enterprise.</p>
                            <div class="flex items-center gap-4">
                                <span>Bantuan</span>
                                <span>Privasi</span>
                                <span>Ketentuan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
