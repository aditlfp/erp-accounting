<div class="sticky top-0 z-30 flex h-20 items-center justify-between gap-4 border-b border-slate-200/80 bg-surface px-4 sm:px-6 lg:px-8">
    <div class="flex items-center gap-3">
        <button type="button"
                aria-label="{{ __('Menu') }}" x-bind:aria-expanded="sidebarOpen.toString()"
                x-on:click="sidebarOpen = true"
                class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-surface text-slate-500 transition hover:bg-slate-50 hover:text-slate-900 lg:hidden">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>

        <div class="flex min-w-0 items-center gap-2">
            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-600 text-sm font-black text-ink">
                LA
            </div>
            <div class="hidden min-[480px]:block">
                <p class="text-sm font-semibold text-slate-900">{{ __('ui.brand.name') }}</p>
                <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-slate-500">{{ __('ui.brand.subtitle') }}</p>
            </div>
        </div>

        <div class="hidden 2xl:block">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-slate-400">{{ __('ui.topbar.operational_view') }}</p>
            <p class="mt-1 text-sm font-medium text-slate-600">{{ __('ui.topbar.workspace') }}</p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <div class="workspace-search" role="search" data-url="{{ route('workspace.search') }}">
            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
            </svg>
            <input type="search" maxlength="80" autocomplete="off" role="combobox"
                   placeholder="{{ __('ui.topbar.search_hint') }}" aria-label="{{ __('ui.topbar.search_hint') }}"
                   aria-expanded="false" aria-autocomplete="list" aria-controls="workspace-results">
            <kbd>Ctrl K</kbd>
            <div class="search-panel" hidden>
                <div id="workspace-results" role="listbox" aria-label="{{ __('ui.topbar.search_hint') }}"></div>
                <p role="status"></p>
            </div>
        </div>

        <div class="hidden items-center gap-2 rounded-2xl border border-slate-200 bg-surface px-2 py-2 sm:flex">
            <span class="hidden text-xs font-medium text-slate-400 md:inline">{{ __('ui.topbar.language') }}</span>
            @php($currentLocale = app()->getLocale())
            <a href="{{ route('locale.switch', 'id') }}"
               class="{{ $currentLocale === 'id' ? 'bg-blue-600 text-ink' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} rounded-lg px-2.5 py-1 text-xs font-semibold transition">
                ID
            </a>
            <a href="{{ route('locale.switch', 'en') }}"
               class="{{ $currentLocale === 'en' ? 'bg-blue-600 text-ink' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} rounded-lg px-2.5 py-1 text-xs font-semibold transition">
                EN
            </a>
        </div>

        <div class="hidden min-w-0 max-w-[10rem] text-right lg:block">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">{{ __('ui.topbar.session') }}</p>
            <p class="mt-1 truncate text-sm font-semibold text-slate-700">{{ Auth::user()->name }}</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" aria-label="{{ __('Logout') }}"
                    class="inline-flex h-11 items-center gap-2 rounded-2xl border border-red-200 bg-red-50 px-3 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m-6-3h10.5m0 0-3-3m3 3-3 3" />
                </svg>
                <span class="hidden sm:inline">{{ __('Logout') }}</span>
            </button>
        </form>

        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-sm font-bold text-ink">
            {{ str(Auth::user()->name)->substr(0, 1)->upper() }}
        </div>
    </div>
</div>
