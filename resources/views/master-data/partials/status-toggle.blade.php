@php
    $checked = $checked ?? true;
    $label = $label ?? 'Status aktif';
    $helper = $helper ?? 'Nonaktifkan jika data tidak lagi digunakan di operasional.';
@endphp

<div class="rounded-2xl border border-slate-200/80 bg-slate-50 px-4 py-4">
    <label class="flex items-start gap-3">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            @checked(old('is_active', $checked))
            class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/20">
        <span>
            <span class="block text-sm font-semibold text-slate-900">{{ $label }}</span>
            <span class="mt-1 block text-sm text-slate-500">{{ $helper }}</span>
        </span>
    </label>
</div>
