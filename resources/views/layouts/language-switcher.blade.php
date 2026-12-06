<div class="flex items-center gap-1 rounded-lg border border-slate-700 bg-slate-900 p-1 text-xs" aria-label="{{ __('ui.language.label') }}">
    @foreach (['id' => 'ID', 'en' => 'EN'] as $locale => $label)
        <form action="{{ route('language.update') }}" method="POST">
            @csrf
            <input type="hidden" name="locale" value="{{ $locale }}">
            <input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}">
            <button type="submit"
                class="rounded-md px-2 py-1 font-semibold transition-colors {{ app()->isLocale($locale) ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white' }}"
                aria-pressed="{{ app()->isLocale($locale) ? 'true' : 'false' }}">
                {{ $label }}
            </button>
        </form>
    @endforeach
</div>
