<dialog class="card-details-dialog" data-card-details-modal aria-labelledby="card-details-title">
    <div class="card-details-dialog__shell">
        <header class="card-details-dialog__header">
            <h2 id="card-details-title" class="text-lg font-bold text-white" data-card-details-title>
                {{ __('ui.snake.detail_title') }}
            </h2>
            <form method="dialog">
                <button type="submit" class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-slate-300 hover:bg-white/10 hover:text-white" aria-label="{{ __('ui.snake.close') }}">✕</button>
            </form>
        </header>
        <div class="card-details-dialog__content" data-card-details-content></div>
    </div>
</dialog>
