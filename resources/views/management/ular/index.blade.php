@extends('layouts.admin')
@section('page_title', __('ui.navigation.manage_snakes'))

@section('content')
<section class="space-y-6">
    <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-white">{{ __('ui.snake.list_title') }}</h2>
            <p class="text-sm text-slate-300">{{ __('ui.snake.list_description') }}</p>
        </div>
        <button type="button" class="btn-primary shadow-lg shadow-emerald-950/50" data-open-snake-create>
            <span>➕</span>
            <span>{{ __('ui.snake.add') }}</span>
        </button>
    </header>

    @if (session('success'))
        <div class="glass-notice px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif

    <div class="glass-panel p-4 md:p-6">
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-black/10">
            <table class="w-full table-fixed border-collapse text-left text-sm text-slate-300">
                <thead class="border-b border-white/10 bg-black/20 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="w-[5%] px-2 py-3">#</th>
                        <th class="w-[20%] px-2 py-3">{{ __('ui.snake.popular_name') }}</th>
                        <th class="w-[22%] px-2 py-3">{{ __('ui.snake.scientific_name') }}</th>
                        <th class="w-[17%] px-2 py-3">{{ __('ui.snake.venom_level') }}</th>
                        <th class="w-[13%] px-2 py-3">{{ __('ui.snake.conservation') }}</th>
                        <th class="w-[23%] px-2 py-3 text-center">{{ __('ui.snake.actions') }}</th>
                    </tr>
                </thead>
                <tbody id="ular-table-body" class="divide-y divide-white/10">
                    @forelse ($ulars as $ular)
                        <tr id="ular-row-{{ $ular->slug }}" class="transition hover:bg-white/5">
                            <td class="truncate px-2 py-3 font-mono text-slate-500">{{ $loop->iteration }}</td>
                            <td class="max-w-56 truncate px-2 py-3 font-semibold text-white" title="{{ $ular->display_name }}">
                                {{ $ular->display_name }}
                            </td>
                            <td class="max-w-56 truncate px-2 py-3 italic text-slate-300" title="{{ $ular->nama_ilmiah }}">
                                {{ $ular->nama_ilmiah }}
                            </td>
                            <td class="px-2 py-3">
                                @if ($ular->tingkatBisa)
                                    <span class="rounded-full border px-2.5 py-1 text-xs font-semibold {{ $ular->tingkatBisa->kategori === 'BERBISA TINGGI' ? 'border-rose-300/20 bg-rose-400/10 text-rose-200' : 'border-emerald-300/20 bg-emerald-400/10 text-emerald-200' }}">
                                        {{ __('ui.venom.'.strtolower(str_replace(' ', '_', $ular->tingkatBisa->kategori))) }}
                                    </span>
                                @else
                                    <span class="text-slate-500">-</span>
                                @endif
                            </td>
                            <td class="truncate px-2 py-3 font-medium" title="{{ $ular->status_konservasi ?: __('ui.snake.not_recorded') }}">{{ $ular->status_konservasi ?: __('ui.snake.not_recorded') }}</td>
                            <td class="px-2 py-3 text-center">
                                <div class="snake-table-actions flex flex-nowrap items-center justify-center gap-1">
                                    <a href="{{ route('management.ular.show', $ular) }}" class="btn-secondary p-1.5 text-xs" aria-label="{{ __('ui.snake.detail') }}" title="{{ __('ui.snake.detail') }}">
                                        <span aria-hidden="true">👁️</span>
                                        <span class="sr-only">{{ __('ui.snake.detail') }}</span>
                                    </a>
                                    @if (auth()->user()->hasRole(['admin', 'editor']))
                                        <button
                                            type="button"
                                            class="btn-secondary p-1.5 text-xs"
                                            data-open-snake-edit
                                            data-form-data-url="{{ route('management.ular.form-data', $ular) }}"
                                            data-update-url="{{ route('management.ular.update', $ular) }}"
                                            aria-label="{{ __('ui.snake.edit') }}"
                                            title="{{ __('ui.snake.edit') }}"
                                        >
                                            <span aria-hidden="true">✏️</span>
                                            <span class="sr-only">{{ __('ui.snake.edit') }}</span>
                                        </button>
                                    @endif
                                    @if (auth()->user()->hasRole('admin'))
                                        <button
                                            type="button"
                                            class="btn-danger p-1.5 text-xs"
                                            data-open-snake-delete
                                            data-delete-url="{{ route('management.ular.destroy', $ular) }}"
                                            aria-label="{{ __('ui.snake.delete') }}"
                                            title="{{ __('ui.snake.delete') }}"
                                        >
                                            <span aria-hidden="true">🗑️</span>
                                            <span class="sr-only">{{ __('ui.snake.delete') }}</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">{{ __('ui.snake.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<div
    class="modal-overlay hidden snake-form-modal"
    data-snake-form-modal
    data-store-url="{{ route('management.ular.store') }}"
    data-initial-update-url="{{ $formUlar ? route('management.ular.update', $formUlar) : '' }}"
    data-initial-galleries="{{ json_encode($formUlar?->galeris?->map(fn ($image, $index) => [
        'id' => $image->getKey(),
        'url_gambar' => $image->url_gambar,
        'caption' => old('galeris.'.$index.'.caption', $image->caption),
        'caption_en' => old('galeris.'.$index.'.caption_en', $image->caption_en),
    ])->values()->all() ?? [], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
    data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
    data-translations="{{ json_encode([
        'add' => __('ui.snake.create_title'),
        'edit' => __('ui.snake.edit_title'),
        'loading' => __('ui.snake.loading'),
        'loadError' => __('ui.snake.modal_load_error'),
        'save' => __('ui.snake.save'),
        'update' => __('ui.snake.update'),
        'gallery' => __('ui.snake.gallery'),
        'captionId' => __('ui.snake.caption').' ('.__('ui.snake.indonesian_text').')',
        'captionEn' => __('ui.snake.caption').' ('.__('ui.snake.english_text').')',
        'imageAlt' => __('ui.snake.gallery'),
    ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
>
    <section class="modal-card snake-form-modal-card space-y-4" role="dialog" aria-modal="true" aria-labelledby="snake-form-title">
        <header class="sticky top-0 z-10 -mx-6 -mt-6 flex items-center justify-between gap-4 border-b border-white/10 bg-[#0b1d16]/95 px-6 py-4 backdrop-blur-xl">
            <h2 id="snake-form-title" class="text-lg font-bold text-white" data-snake-form-title>{{ $formUlar ? __('ui.snake.edit_title') : __('ui.snake.create_title') }}</h2>
            <button type="button" class="text-slate-400 transition hover:text-white" data-snake-form-close aria-label="{{ __('ui.snake.close') }}">✕</button>
        </header>

        <p class="hidden rounded-xl border border-rose-300/20 bg-rose-400/10 p-3 text-sm text-rose-100" data-snake-form-error role="alert"></p>
        @if ($errors->any())
            <div class="rounded-xl border border-rose-300/20 bg-rose-400/10 p-3 text-sm text-rose-100" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ $formUlar ? route('management.ular.update', $formUlar) : route('management.ular.store') }}"
            method="POST"
            class="snake-form space-y-6"
            data-snake-form
        >
            @csrf
            <input type="hidden" name="_method" value="{{ old('_method') }}" data-snake-form-method @disabled(old('_method') !== 'PUT')>
            <input type="hidden" name="edit_slug" value="{{ old('edit_slug') }}">
            @include('management.ular.partials.fields', ['ular' => null, 'includeGallery' => false])
            <div data-snake-gallery-fields></div>
            <div class="snake-form-actions flex flex-col-reverse justify-end gap-3 sm:flex-row">
                <button type="button" class="btn-secondary" data-close-snake-form>{{ __('ui.snake.cancel') }}</button>
                <button type="submit" class="btn-primary" data-snake-form-submit>{{ $formUlar ? __('ui.snake.update') : __('ui.snake.save') }}</button>
            </div>
        </form>
    </section>
</div>
@endsection

<div class="modal-overlay hidden" data-snake-delete-modal>
    <section class="modal-card mx-4 space-y-4 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="snake-delete-title">
        <div class="text-center">
            <span class="mb-2 block text-4xl" aria-hidden="true">🗑️</span>
            <h2 id="snake-delete-title" class="text-lg font-bold text-white">{{ __('ui.snake.delete') }}</h2>
            <p class="mt-1 text-sm text-slate-400">{{ __('ui.snake.delete_confirm') }}</p>
        </div>
        <form method="POST" class="flex items-center gap-3 pt-2" data-snake-delete-form>
            @csrf
            @method('DELETE')
            <button type="button" class="btn-secondary flex-1" data-close-snake-delete>{{ __('ui.snake.cancel') }}</button>
            <button type="submit" class="btn-danger flex-1 py-2.5">{{ __('ui.snake.delete_yes') }}</button>
        </form>
    </section>
</div>

@push('scripts')
<script>
    const snakeRealtimeLabels = {{ \Illuminate\Support\Js::from([
        'new' => __('ui.snake.new_badge'),
        'detail' => __('ui.snake.detail'),
        'notRecorded' => __('ui.snake.not_recorded'),
        'detailUrl' => url('/management/ular'),
        'displayNameField' => app()->isLocale('en') ? 'nama_inggris' : 'nama_lokal',
    ]) }};

    window.onRealtimeUpdate = function (event) {
        if (event.module !== 'ular') {
            return;
        }

        if (event.action === 'created') {
            const tableBody = document.getElementById('ular-table-body');
            const slug = String(event.data.slug ?? '');

            if (!tableBody || slug === '') {
                return;
            }

            document.getElementById('ular-empty-row')?.remove();

            const row = document.createElement('tr');
            row.id = `ular-row-${slug}`;
            row.className = 'transition bg-emerald-400/5 hover:bg-white/5';

            const numberCell = document.createElement('td');
            numberCell.className = 'p-4 font-mono text-slate-500';
            numberCell.textContent = String(tableBody.querySelectorAll('tr').length + 1);
            row.append(numberCell);

            const nameCell = document.createElement('td');
            nameCell.className = 'max-w-56 truncate p-4 font-semibold text-white';
            nameCell.textContent = event.data[snakeRealtimeLabels.displayNameField] || event.data.nama_ilmiah || snakeRealtimeLabels.notRecorded;
            row.append(nameCell);

            const scientificNameCell = document.createElement('td');
            scientificNameCell.className = 'max-w-56 truncate p-4 italic text-slate-300';
            scientificNameCell.textContent = event.data.nama_ilmiah || snakeRealtimeLabels.notRecorded;
            row.append(scientificNameCell);

            const venomCell = document.createElement('td');
            venomCell.className = 'p-4';
            const newBadge = document.createElement('span');
            newBadge.className = 'rounded-full border border-sky-300/20 bg-sky-400/10 px-2.5 py-1 text-xs font-semibold text-sky-200';
            newBadge.textContent = snakeRealtimeLabels.new;
            venomCell.append(newBadge);
            row.append(venomCell);

            const conservationCell = document.createElement('td');
            conservationCell.className = 'p-4 font-medium';
            conservationCell.textContent = event.data.status_konservasi || snakeRealtimeLabels.notRecorded;
            row.append(conservationCell);

            const actionsCell = document.createElement('td');
            actionsCell.className = 'p-4 text-center';
            const detailsLink = document.createElement('a');
            detailsLink.className = 'btn-secondary px-3 py-1.5 text-xs';
            detailsLink.href = `${snakeRealtimeLabels.detailUrl}/${encodeURIComponent(slug)}`;
            detailsLink.textContent = snakeRealtimeLabels.detail;
            actionsCell.append(detailsLink);
            row.append(actionsCell);

            tableBody.prepend(row);
        } else if (event.action === 'deleted') {
            document.getElementById(`ular-row-${event.data.slug}`)?.remove();
        } else if (event.action === 'updated') {
            window.location.reload();
        }
    };
</script>
@endpush
