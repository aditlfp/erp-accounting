@props([
    'headers' => [],
    'striped' => true,
])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-slate-200/80 bg-surface']) }}>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200/80 text-left text-sm text-slate-700">
            @if (count($headers) > 0)
                <thead class="bg-slate-50">
                    <tr>
                        @foreach ($headers as $header)
                            <th class="px-4 py-3 text-sm font-semibold text-slate-500">{{ __($header) }}</th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            <tbody class="divide-y divide-slate-200/80 {{ $striped ? '[&>tr:nth-child(even)]:bg-slate-50/50' : '' }}">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
