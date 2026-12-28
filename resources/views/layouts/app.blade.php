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
        <div x-data="{ sidebarOpen: false }" class="erp-shell">
            @include('layouts.partials.app-topbar')

            <div x-cloak
                 x-show="sidebarOpen"
                 x-transition.opacity
                 class="fixed inset-0 z-40 bg-slate-950/40 lg:hidden"
                 x-on:click="sidebarOpen = false"></div>

            <div class="flex min-h-[calc(100vh-5rem)]">
                <div class="hidden w-80 shrink-0 border-r border-slate-200/80 bg-surface lg:block">
                    @include('layouts.partials.app-sidebar')
                </div>

                <div x-cloak
                     x-show="sidebarOpen"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="-translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="-translate-x-full"
                     class="fixed inset-y-20 left-0 z-50 w-80 max-w-[90vw] lg:hidden">
                    <div class="h-full bg-surface">
                        @include('layouts.partials.app-sidebar')
                    </div>
                </div>

                <div class="flex min-w-0 flex-1 flex-col">
                    <div class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                        <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
                            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                                @isset($breadcrumbs)
                                    {{ $breadcrumbs }}
                                @else
                                    <span class="font-medium text-slate-400">ERP</span>
                                    <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
                                    </svg>
                                    <span class="font-semibold text-slate-600">Dashboard</span>
                                @endisset
                            </div>

                            @isset($header)
                                <div>
                                    {{ $header }}
                                </div>
                            @endisset

                            <main class="min-w-0">
                                {{ $slot }}
                            </main>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
