@extends('layouts.admin')
@section('page_title', __('ui.navigation.manage_snakes'))
@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">{{ __('ui.snake.list_title') }}</h2>
        <p class="text-sm text-slate-300">{{ __('ui.snake.list_description') }}</p>
    </div>
    <a href="{{ route('management.ular.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium shadow-sm">
        + {{ __('ui.snake.add') }}
    </a>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                <th class="p-4">#</th>
                <th class="p-4">{{ __('ui.snake.popular_name') }}</th>
                <th class="p-4">{{ __('ui.snake.scientific_name') }}</th>
                <th class="p-4">{{ __('ui.snake.venom_level') }}</th>
                <th class="p-4">{{ __('ui.snake.conservation') }}</th>
                <th class="p-4 text-center">{{ __('ui.snake.actions') }}</th>
            </tr>
        </thead>
        <tbody id="ular-table-body" class="divide-y divide-gray-200 text-sm">
            @forelse($ulars as $ular)
            <tr id="ular-row-{{ $ular->slug }}" class="hover:bg-slate-50 transition">
                <td class="p-4 font-mono text-gray-500">{{ $loop->iteration }}</td>
                <td class="p-4 font-semibold text-gray-900">{{ $ular->display_name }}</td>
                <td class="p-4 italic text-gray-600">{{ $ular->nama_ilmiah }}</td>
                <td class="p-4">
                    <span class="px-2 py-1 rounded-full text-xs font-bold 
                        {{ $ular->tingkatBisa->kategori === 'BERBISA TINGGI' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                        {{ $ular->tingkatBisa ? __('ui.venom.'.strtolower(str_replace(' ', '_', $ular->tingkatBisa->kategori))) : '-' }}
                    </span>
                </td>
                <td class="p-4 font-medium">{{ $ular->status_konservasi }}</td>
                <td class="p-4 text-center space-x-2">
                    <a href="{{ route('management.ular.show', $ular) }}" class="text-blue-600 hover:underline">{{ __('ui.snake.detail') }}</a>
                    @if (auth()->user()->hasRole(['admin', 'editor']))
                        <a href="{{ route('management.ular.edit', $ular) }}" class="text-amber-600 hover:underline">{{ __('ui.snake.edit') }}</a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-6 text-center text-gray-500">{{ __('ui.snake.empty') }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
@push('scripts')
<script>
    /**
     * Callback JavaScript yang dipanggil saat WebSocket menerima event broadcasting
     */
    window.onRealtimeUpdate = function(event) {
        // Cek apakah update ditujukan untuk modul 'ular'
        if (event.module === 'ular') {
            const tableBody = document.getElementById('ular-table-body');
            if (event.action === 'created') {
                const displayNameField = '{{ app()->isLocale('en') ? 'nama_inggris' : 'nama_lokal' }}';
                // Tambahkan baris baru ke tabel secara dinamis tanpa refresh halaman
                const newRow = `
                    <tr id="ular-row-${event.data.slug}" class="bg-emerald-50 hover:bg-slate-50 transition">
                        <td class="p-4 font-mono text-gray-500">${tableBody.children.length + 1}</td>
                        <td class="p-4 font-semibold text-gray-900">${event.data[displayNameField] || event.data.nama_ilmiah}</td>
                        <td class="p-4 italic text-gray-600">${event.data.nama_ilmiah}</td>
                        <td class="p-4"><span class="px-2 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">{{ __('ui.snake.new_badge') }}</span></td>
                        <td class="p-4 font-medium">${event.data.status_konservasi}</td>
                        <td class="p-4 text-center">
                            <a href="{{ route('management.ular.index') }}/${encodeURIComponent(event.data.slug)}" class="text-blue-600 hover:underline">{{ __('ui.snake.detail') }}</a>
                        </td>
                    </tr>
                `;
                tableBody.insertAdjacentHTML('afterbegin', newRow);
            } 
            else if (event.action === 'deleted') {
                // Hapus elemen baris dari DOM secara halus
                const existingRow = document.getElementById(`ular-row-${event.data.slug}`);
                if (existingRow) {
                    existingRow.remove();
                }
            } 
            else if (event.action === 'updated') {
                // Dalam skenario sederhana, lakukan penandaan atau perbarui baris yang cocok
                window.location.reload(); 
            }
        }
    };
</script>
@endpush