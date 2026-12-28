<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Print {{ $title }}</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="bg-white text-slate-900">
        <div class="mx-auto max-w-6xl px-6 py-8">
            <div class="flex items-start justify-between border-b border-slate-200 pb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-slate-400">ERP Accounting</p>
                    <h1 class="mt-2 text-3xl font-black tracking-[-0.03em] text-slate-900">{{ $title }}</h1>
                    <p class="mt-2 text-sm text-slate-500">{{ $description }}</p>
                </div>
                <div class="text-right text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">Period</p>
                    <p>{{ $period['label'] }}</p>
                </div>
            </div>

            <div class="mt-6 space-y-6">
                @include('reports.accounting.partials.summary-cards')
                @if (!empty($formula))
                    <p class="text-sm font-semibold text-slate-600">Formula: {{ $formula }}</p>
                @endif
                @include('reports.accounting.partials.tables')
            </div>
        </div>

        <script>
            window.addEventListener('load', () => window.print());
        </script>
    </body>
</html>
