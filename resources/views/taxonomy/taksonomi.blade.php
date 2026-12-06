<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.taxonomy.title') }} - {{ __('ui.site.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/dashboard.css', 'resources/css/taxonomy/taksonomi.css', 'resources/js/app.js'])
</head>
<body class="glass-body min-h-screen flex font-['Plus_Jakarta_Sans']">
    @include('layouts.nature-atmosphere')
    @include('layouts.sidebar')
    <main class="relative z-10 flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto">
        @include('layouts.header')
        <div class="p-6 md:p-8 space-y-6 flex-1">
            <!-- Title & Create Trigger -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="taksonomi-title">{{ __('ui.taxonomy.title') }}</h2>
                    <p class="taksonomi-subtitle">{{ __('ui.taxonomy.description') }}</p>
                </div>
                <button type="button" onclick="openCreateModal()" class="btn-primary shadow-lg shadow-emerald-950/50">
                    <span>➕</span>
                    <span>{{ __('ui.taxonomy.add') }}</span>
                </button>
            </div>
            <!-- Flash Notification -->
            <div id="flash-message"></div>
            <!-- Table Card -->
            <div class="taksonomi-card">
                <div class="taksonomi-table-wrapper">
                    <table class="taksonomi-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('ui.taxonomy.family') }}</th>
                                <th>{{ __('ui.taxonomy.genus') }}</th>
                                <th>{{ __('ui.taxonomy.order') }}</th>
                                <th>{{ __('ui.taxonomy.class') }}</th>
                                <th class="text-right">{{ __('ui.taxonomy.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="taksonomi-table-body">
                            @forelse($taksonomis as $taksonomi)
                                <tr id="taksonomi-row-{{ $taksonomi->id }}">
                                    <td class="text-slate-500">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>
                                        <div>
                                            <span class="text-white font-medium">{{ $taksonomi->famili }}</span>
                                            @if($taksonomi->subfamili)
                                                <span class="taksonomi-badge-sub">{{ __('ui.taxonomy.subfamily') }}: {{ $taksonomi->subfamili }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="taksonomi-badge">
                                            {{ $taksonomi->genus }}
                                        </span>
                                    </td>
                                    <td>{{ $taksonomi->ordo }}</td>
                                    <td>{{ $taksonomi->kelas }}</td>
                                    <td class="text-right">
                                        <div class="taksonomi-actions">
                                            <a href="{{ route('taxonomy.taksonomi.show', $taksonomi->id) }}" class="btn-secondary text-xs px-3 py-1.5">
                                                {{ __('ui.taxonomy.detail') }}
                                            </a>
                                            <button type="button" onclick="openEditModal({{ json_encode($taksonomi) }})" class="btn-secondary text-xs px-3 py-1.5">
                                                {{ __('ui.taxonomy.edit') }}
                                            </button>
                                            <button type="button" onclick="openDeleteModal('{{ route('taxonomy.taksonomi.destroy', $taksonomi->id) }}', {{ $taksonomi->id }})" class="btn-danger">
                                                {{ __('ui.taxonomy.delete') }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="taksonomi-empty-row">
                                    <td colspan="6" class="taksonomi-empty">
                                        {{ __('ui.taxonomy.empty') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @include('layouts.footer')
    </main>
    <!-- Modal Form (Tambah / Edit) -->
    <div id="taksonomi-form-modal" class="modal-overlay hidden">
        <div class="modal-card max-w-lg mx-4 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 id="modal-title" class="text-base font-bold text-white">{{ __('ui.taxonomy.add') }}</h3>
                <button type="button" onclick="closeTaksonomiModal()" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <form id="taksonomi-form" action="{{ route('taxonomy.taksonomi.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="form-method" name="_method" value="POST">
                <input type="hidden" id="edit-id" name="edit_id" value="">
                <div class="taksonomi-form-grid">
                    <div>
                        <label class="taksonomi-label">{{ __('ui.taxonomy.kingdom') }} <span class="taksonomi-required">*</span></label>
                        <input type="text" id="input-kerajaan" name="kerajaan" value="Animalia" required class="form-input">
                    </div>
                    <div>
                        <label class="taksonomi-label">{{ __('ui.taxonomy.phylum') }} <span class="taksonomi-required">*</span></label>
                        <input type="text" id="input-filum" name="filum" value="Chordata" required class="form-input">
                    </div>
                    <div>
                        <label class="taksonomi-label">{{ __('ui.taxonomy.class') }} <span class="taksonomi-required">*</span></label>
                        <input type="text" id="input-kelas" name="kelas" value="Reptilia" required class="form-input">
                    </div>
                    <div>
                        <label class="taksonomi-label">{{ __('ui.taxonomy.order') }} <span class="taksonomi-required">*</span></label>
                        <input type="text" id="input-ordo" name="ordo" value="Squamata" required class="form-input">
                    </div>
                    <div>
                        <label class="taksonomi-label">{{ __('ui.taxonomy.suborder') }}</label>
                        <input type="text" id="input-subordo" name="subordo" value="Serpentes" class="form-input">
                    </div>
                    <div>
                        <label class="taksonomi-label">{{ __('ui.taxonomy.family') }} <span class="taksonomi-required">*</span></label>
                        <input type="text" id="input-famili" name="famili" required class="form-input" placeholder="{{ __('ui.taxonomy.example_family') }}">
                    </div>
                    <div>
                        <label class="taksonomi-label">{{ __('ui.taxonomy.subfamily') }}</label>
                        <input type="text" id="input-subfamili" name="subfamili" class="form-input" placeholder="{{ __('ui.taxonomy.optional_subfamily') }}">
                    </div>
                    <div>
                        <label class="taksonomi-label">{{ __('ui.taxonomy.genus') }} <span class="taksonomi-required">*</span></label>
                        <input type="text" id="input-genus" name="genus" required class="form-input" placeholder="{{ __('ui.taxonomy.example_genus') }}">
                    </div>
                </div>
                <div class="taksonomi-form-actions">
                    <button type="button" onclick="closeTaksonomiModal()" class="btn-secondary flex-1">{{ __('ui.taxonomy.cancel') }}</button>
                    <button type="submit" id="submit-btn" class="btn-primary flex-1">{{ __('ui.taxonomy.save') }}</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Konfirmasi Hapus -->
    <div id="delete-modal" class="modal-overlay hidden">
        <div class="modal-card mx-4 shadow-2xl space-y-4">
            <div class="text-center">
                <span class="text-4xl block mb-2">🗑️</span>
                <h3 class="text-lg font-bold text-white">{{ __('ui.taxonomy.delete') }} {{ __('ui.taxonomy.title') }}</h3>
                <p class="text-xs text-slate-400 mt-1">{{ __('ui.taxonomy.delete_confirm') }}</p>
            </div>
            <form id="delete-form" action="" method="POST" class="flex items-center gap-3 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="btn-secondary flex-1">{{ __('ui.taxonomy.cancel') }}</button>
                <button type="submit" id="delete-confirm-btn" class="btn-danger flex-1 py-2.5">{{ __('ui.taxonomy.delete_yes') }}</button>
            </form>
        </div>
    </div>
    @include('layouts.modal-logout')
    <script>
        // ============================================
        // CRUD Operations dengan AJAX Real-time
        // ============================================
        
        // CSRF Token Setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const ui = {{ \Illuminate\Support\Js::from([
            'add' => __('ui.taxonomy.add'),
            'edit' => __('ui.taxonomy.edit'),
            'save' => __('ui.taxonomy.save'),
            'update' => __('ui.taxonomy.update'),
            'delete' => __('ui.taxonomy.delete_yes'),
            'saving' => __('ui.users.saving'),
            'deleting' => __('ui.users.deleting'),
            'created' => __('ui.taxonomy.created'),
            'saved' => __('ui.taxonomy.saved'),
            'deleted' => __('ui.taxonomy.deleted'),
            'error' => __('ui.flash.generic_error'),
            'checkForm' => __('ui.flash.check_form'),
            'serverError' => __('ui.flash.server_error'),
            'detail' => __('ui.taxonomy.detail'),
            'empty' => __('ui.taxonomy.empty'),
            'subfamily' => __('ui.taxonomy.subfamily'),
        ]) }};

        // ============================================
        // CREATE Modal
        // ============================================
        function openCreateModal() {
            document.getElementById('modal-title').innerText = ui.add;
            document.getElementById('taksonomi-form').action = "{{ route('taxonomy.taksonomi.store') }}";
            document.getElementById('form-method').value = 'POST';
            document.getElementById('edit-id').value = '';
            document.getElementById('submit-btn').innerText = ui.save;
            document.getElementById('submit-btn').disabled = false;

            // Reset form
            document.getElementById('input-kerajaan').value = 'Animalia';
            document.getElementById('input-filum').value = 'Chordata';
            document.getElementById('input-kelas').value = 'Reptilia';
            document.getElementById('input-ordo').value = 'Squamata';
            document.getElementById('input-subordo').value = 'Serpentes';
            document.getElementById('input-famili').value = '';
            document.getElementById('input-subfamili').value = '';
            document.getElementById('input-genus').value = '';

            // Hapus error message sebelumnya
            document.querySelectorAll('.form-error').forEach(el => el.remove());

            document.getElementById('taksonomi-form-modal').classList.remove('hidden');
        }

        // ============================================
        // EDIT Modal
        // ============================================
        function openEditModal(taksonomi) {
            document.getElementById('modal-title').innerText = ui.edit;
            document.getElementById('taksonomi-form').action = `/taxonomy/taksonomi/${taksonomi.id}`;
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('edit-id').value = taksonomi.id;
            document.getElementById('submit-btn').innerText = ui.update;
            document.getElementById('submit-btn').disabled = false;

            // Isi form dengan data
            document.getElementById('input-kerajaan').value = taksonomi.kerajaan;
            document.getElementById('input-filum').value = taksonomi.filum;
            document.getElementById('input-kelas').value = taksonomi.kelas;
            document.getElementById('input-ordo').value = taksonomi.ordo;
            document.getElementById('input-subordo').value = taksonomi.subordo || '';
            document.getElementById('input-famili').value = taksonomi.famili;
            document.getElementById('input-subfamili').value = taksonomi.subfamili || '';
            document.getElementById('input-genus').value = taksonomi.genus;

            // Hapus error message sebelumnya
            document.querySelectorAll('.form-error').forEach(el => el.remove());

            document.getElementById('taksonomi-form-modal').classList.remove('hidden');
        }

        // ============================================
        // Close Modal
        // ============================================
        function closeTaksonomiModal() {
            document.getElementById('taksonomi-form-modal').classList.add('hidden');
            // Reset submit button
            document.getElementById('submit-btn').disabled = false;
            document.getElementById('submit-btn').innerText = ui.save;
        }

        // ============================================
        // DELETE Modal
        // ============================================
        let deleteId = null;

        function openDeleteModal(actionUrl, id) {
            deleteId = id;
            document.getElementById('delete-form').action = actionUrl;
            document.getElementById('delete-modal').classList.remove('hidden');
            document.getElementById('delete-confirm-btn').disabled = false;
            document.getElementById('delete-confirm-btn').innerText = ui.delete;
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            deleteId = null;
            document.getElementById('delete-confirm-btn').disabled = false;
            document.getElementById('delete-confirm-btn').innerText = ui.delete;
        }

        // ============================================
        // SUBMIT Form dengan AJAX (Create & Update)
        // ============================================
        document.getElementById('taksonomi-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const method = document.getElementById('form-method').value;
            const isEdit = method === 'PUT';
            const url = form.action;

            // Disable button
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerText = ui.saving;

            // Hapus error sebelumnya
            document.querySelectorAll('.form-error').forEach(el => el.remove());

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw { response, data };
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    // Tutup modal
                    closeTaksonomiModal();

                    if (isEdit) {
                        // Update row di tabel
                        updateTableRow(data.data);
                        showFlashMessage('success', ui.saved);
                    } else {
                        // Tambah row baru di tabel
                        addTableRow(data.data);
                        showFlashMessage('success', ui.created);
                    }
                } else {
                    showFlashMessage('error', data.message || ui.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);

                // Handle validation errors
                if (error.data && error.data.errors) {
                    const errors = error.data.errors;
                    Object.keys(errors).forEach(key => {
                        const input = document.querySelector(`[name="${key}"]`);
                        if (input) {
                            const errorMsg = document.createElement('p');
                            errorMsg.className = 'form-error text-red-400 text-xs mt-1';
                            errorMsg.textContent = errors[key][0];
                            input.parentNode.appendChild(errorMsg);
                        }
                    });
                    showFlashMessage('error', ui.checkForm);
                } else if (error.data && error.data.message) {
                    showFlashMessage('error', error.data.message);
                } else {
                    showFlashMessage('error', ui.serverError);
                }

                // Enable button kembali
                submitBtn.disabled = false;
                submitBtn.innerText = isEdit ? ui.update : ui.save;
            });
        });

        // ============================================
        // DELETE dengan AJAX
        // ============================================
        document.getElementById('delete-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const url = form.action;

            // Disable button
            const deleteBtn = document.getElementById('delete-confirm-btn');
            deleteBtn.disabled = true;
            deleteBtn.innerText = ui.deleting;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw { response, data };
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    closeDeleteModal();
                    removeTableRow(data.id);
                    showFlashMessage('success', ui.deleted);
                } else {
                    showFlashMessage('error', data.message || ui.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (error.data && error.data.message) {
                    showFlashMessage('error', error.data.message);
                } else {
                    showFlashMessage('error', ui.serverError);
                }

                // Enable button kembali
                deleteBtn.disabled = false;
                deleteBtn.innerText = ui.delete;
            });
        });

        // ============================================
        // FUNGSI MANIPULASI TABEL
        // ============================================

        // Tambah row baru
        function addTableRow(data) {
            const tbody = document.getElementById('taksonomi-table-body');

            // Hapus empty row jika ada
            const emptyRow = document.getElementById('taksonomi-empty-row');
            if (emptyRow) {
                emptyRow.remove();
            }

            const rowCount = tbody.children.length + 1;
            const row = document.createElement('tr');
            row.id = `taksonomi-row-${data.id}`;
            row.innerHTML = `
                <td class="text-slate-500">${rowCount}</td>
                <td>
                    <div>
                        <span class="text-white font-medium">${data.famili}</span>
                        ${data.subfamili ? `<span class="taksonomi-badge-sub">${ui.subfamily}: ${data.subfamili}</span>` : ''}
                    </div>
                </td>
                <td>
                    <span class="taksonomi-badge">${data.genus}</span>
                </td>
                <td>${data.ordo}</td>
                <td>${data.kelas}</td>
                <td class="text-right">
                    <div class="taksonomi-actions">
                        <a href="/taxonomy/taksonomi/${data.id}" class="btn-secondary text-xs px-3 py-1.5">
                            ${ui.detail}
                        </a>
                        <button type="button" onclick="openEditModal(${JSON.stringify(data).replace(/"/g, '&quot;')})" class="btn-secondary text-xs px-3 py-1.5">
                            ${ui.edit}
                        </button>
                        <button type="button" onclick="openDeleteModal('/taxonomy/taksonomi/${data.id}', ${data.id})" class="btn-danger">
                            ${ui.delete}
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        }

        // Update row
        function updateTableRow(data) {
            const row = document.getElementById(`taksonomi-row-${data.id}`);
            if (!row) return;

            // Update nomor urut
            const tbody = document.getElementById('taksonomi-table-body');
            const rows = tbody.querySelectorAll('tr');
            rows.forEach((r, index) => {
                const td = r.querySelector('td:first-child');
                if (td) td.textContent = index + 1;
            });

            // Update konten row
            const cells = row.querySelectorAll('td');
            if (cells.length >= 6) {
                cells[1].innerHTML = `
                    <div>
                        <span class="text-white font-medium">${data.famili}</span>
                        ${data.subfamili ? `<span class="taksonomi-badge-sub">${ui.subfamily}: ${data.subfamili}</span>` : ''}
                    </div>
                `;
                cells[2].innerHTML = `<span class="taksonomi-badge">${data.genus}</span>`;
                cells[3].textContent = data.ordo;
                cells[4].textContent = data.kelas;
                cells[5].innerHTML = `
                    <div class="taksonomi-actions">
                        <a href="/taxonomy/taksonomi/${data.id}" class="btn-secondary text-xs px-3 py-1.5">
                            ${ui.detail}
                        </a>
                        <button type="button" onclick="openEditModal(${JSON.stringify(data).replace(/"/g, '&quot;')})" class="btn-secondary text-xs px-3 py-1.5">
                            ${ui.edit}
                        </button>
                        <button type="button" onclick="openDeleteModal('/taxonomy/taksonomi/${data.id}', ${data.id})" class="btn-danger">
                            ${ui.delete}
                        </button>
                    </div>
                `;
            }
        }

        // Hapus row
        function removeTableRow(id) {
            const row = document.getElementById(`taksonomi-row-${id}`);
            if (row) {
                row.remove();
                // Update nomor urut
                const tbody = document.getElementById('taksonomi-table-body');
                const rows = tbody.querySelectorAll('tr');
                rows.forEach((r, index) => {
                    const td = r.querySelector('td:first-child');
                    if (td) td.textContent = index + 1;
                });

                // Jika tidak ada data, tampilkan empty row
                if (rows.length === 0) {
                    tbody.innerHTML = `
                        <tr id="taksonomi-empty-row">
                            <td colspan="6" class="taksonomi-empty">
                                ${ui.empty}
                            </td>
                        </tr>
                    `;
                }
            }
        }

        // ============================================
        // FLASH MESSAGE
        // ============================================
        let flashTimeout = null;

        function showFlashMessage(type, message) {
            const container = document.getElementById('flash-message');
            const className = type === 'success' ? 'taksonomi-flash-success' : 'taksonomi-flash-error';
            const icon = type === 'success' ? '✅' : '❌';

            // Clear previous timeout
            if (flashTimeout) {
                clearTimeout(flashTimeout);
            }

            container.innerHTML = `
                <div class="${className}">
                    <span>${icon}</span>
                    <span>${message}</span>
                </div>
            `;

            // Auto hide setelah 5 detik
            flashTimeout = setTimeout(() => {
                container.innerHTML = '';
                flashTimeout = null;
            }, 5000);
        }

        // ============================================
        // TAMPILKAN FLASH MESSAGE DARI SESSION (jika ada)
        // ============================================
        @if(session('success'))
            showFlashMessage('success', '{{ session('success') }}');
        @endif

        @if(session('error'))
            showFlashMessage('error', '{{ session('error') }}');
        @endif

        // ============================================
        // FUNGSI MODAL LOGOUT (Global)
        // ============================================
        function openLogoutModal() {
            const modal = document.getElementById('logout-modal');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('modal-open');
            }
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logout-modal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('modal-open');
            }
        }

        function closeLogoutModalOnOutside(event) {
            const modal = document.getElementById('logout-modal');
            if (event.target === modal) {
                closeLogoutModal();
            }
        }

        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modal = document.getElementById('logout-modal');
                if (modal && !modal.classList.contains('hidden')) {
                    closeLogoutModal();
                }
                const taksonomiModal = document.getElementById('taksonomi-form-modal');
                if (taksonomiModal && !taksonomiModal.classList.contains('hidden')) {
                    closeTaksonomiModal();
                }
                const deleteModal = document.getElementById('delete-modal');
                if (deleteModal && !deleteModal.classList.contains('hidden')) {
                    closeDeleteModal();
                }
            }
        });
    </script>
</body>
</html>