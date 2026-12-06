<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.users.title') }} - {{ __('ui.site.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/dashboard.css', 'resources/css/users.css', 'resources/js/app.js'])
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
                    <h2 class="users-title">{{ __('ui.users.title') }}</h2>
                    <p class="users-subtitle">{{ __('ui.users.description') }}</p>
                </div>
                <button type="button" onclick="openCreateModal()" class="btn-primary shadow-lg shadow-emerald-950/50">
                    <span>➕</span>
                    <span>{{ __('ui.users.add') }}</span>
                </button>
            </div>
            <!-- Flash Notification -->
            <div id="flash-message"></div>
            <!-- Table Card -->
            <div class="users-card">
                <div class="users-table-wrapper">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>{{ __('ui.users.user') }}</th>
                                <th>{{ __('ui.users.username') }}</th>
                                <th>{{ __('ui.users.role') }}</th>
                                <th class="text-right">{{ __('ui.users.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="users-table-body">
                            @forelse($users as $user)
                                <tr id="users-row-{{ $user->id }}">
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="users-avatar users-avatar-primary">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <span class="block text-white font-semibold">{{ $user->name }}</span>
                                                <span class="text-xs text-slate-500">{{ $user->email }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-slate-300">
                                        {{ $user->username }}
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = 'users-badge';
                                            if ($user->role === 'admin') {
                                                $badgeClass .= ' users-badge-admin';
                                            } elseif ($user->role === 'editor') {
                                                $badgeClass .= ' users-badge-editor';
                                            } else {
                                                $badgeClass .= ' users-badge-contributor';
                                            }
                                        @endphp
                                        <span class="{{ $badgeClass }}">
                                            {{ __('ui.users.'.$user->role) }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <div class="users-actions">
                                            <a href="{{ route('users.show', $user->id) }}" class="btn-secondary text-xs px-3 py-1.5">
                                                {{ __('ui.users.detail') }}
                                            </a>
                                            <button type="button" onclick="openEditModal({{ json_encode($user) }})" class="btn-secondary text-xs px-3 py-1.5">
                                                {{ __('ui.users.edit') }}
                                            </button>
                                            <button type="button" onclick="openDeleteModal('{{ route('users.destroy', $user->id) }}', {{ $user->id }})" class="btn-danger">
                                                {{ __('ui.users.delete') }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="users-empty-row">
                                    <td colspan="4" class="users-empty">
                                        {{ __('ui.users.empty') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($users->hasPages())
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
        @include('layouts.footer')
    </main>
    <!-- Modal Form (Tambah / Edit) -->
    <div id="user-form-modal" class="modal-overlay hidden">
        <div class="modal-card max-w-lg mx-4 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 id="modal-title" class="text-base font-bold text-white">{{ __('ui.users.add_title') }}</h3>
                <button type="button" onclick="closeUserModal()" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <form id="user-form" action="{{ route('users.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="form-method" name="_method" value="POST">
                <input type="hidden" id="edit-id" name="edit_id" value="">
                <div>
                    <label class="users-label">{{ __('ui.users.full_name') }} <span class="users-required">*</span></label>
                    <input type="text" id="input-name" name="name" required class="form-input" placeholder="{{ __('ui.users.name_placeholder') }}">
                </div>
                <div class="users-form-grid">
                    <div>
                        <label class="users-label">{{ __('ui.users.username') }} <span class="users-required">*</span></label>
                        <input type="text" id="input-username" name="username" required class="form-input" placeholder="{{ __('ui.users.username') }}">
                    </div>
                    <div>
                        <label class="users-label">{{ __('ui.users.role') }} <span class="users-required">*</span></label>
                        <select id="input-role" name="role" class="form-input">
                            <option value="contributor">{{ __('ui.users.contributor') }}</option>
                            <option value="editor">{{ __('ui.users.editor') }}</option>
                            <option value="admin">{{ __('ui.users.admin') }}</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="users-label">{{ __('ui.users.email') }} <span class="users-required">*</span></label>
                    <input type="email" id="input-email" name="email" required class="form-input" placeholder="{{ __('ui.users.email_placeholder') }}">
                </div>
                <div>
                    <label class="users-label">
                        {{ __('ui.users.password') }} <span class="users-required" id="password-required">*</span>
                        <span id="password-hint" class="users-password-hint hidden">{{ __('ui.users.password_unchanged') }}</span>
                    </label>
                    <input type="password" id="input-password" name="password" class="form-input" placeholder="••••••••">
                </div>
                <div class="users-form-actions">
                    <button type="button" onclick="closeUserModal()" class="btn-secondary flex-1">{{ __('ui.users.cancel') }}</button>
                    <button type="submit" id="submit-btn" class="btn-primary flex-1">{{ __('ui.users.save') }}</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Konfirmasi Hapus -->
    <div id="delete-modal" class="modal-overlay hidden">
        <div class="modal-card mx-4 shadow-2xl space-y-4">
            <div class="text-center">
                <span class="text-4xl block mb-2">🗑️</span>
                <h3 class="text-lg font-bold text-white">{{ __('ui.users.delete_title') }}</h3>
                <p class="text-xs text-slate-400 mt-1">{{ __('ui.users.delete_confirm') }}</p>
            </div>
            <form id="delete-form" action="" method="POST" class="flex items-center gap-3 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="btn-secondary flex-1">{{ __('ui.users.cancel') }}</button>
                <button type="submit" id="delete-confirm-btn" class="btn-danger flex-1 py-2.5">{{ __('ui.users.delete_yes') }}</button>
            </form>
        </div>
    </div>
    @include('layouts.modal-logout')
    <script>
        // ============================================
        // CRUD Operations dengan AJAX Real-time
        // ============================================
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const ui = {{ \Illuminate\Support\Js::from([
            'add' => __('ui.users.add_title'),
            'edit' => __('ui.users.edit_title'),
            'empty' => __('ui.users.empty'),
            'save' => __('ui.users.save'),
            'update' => __('ui.taxonomy.update'),
            'delete' => __('ui.users.delete_yes'),
            'saving' => __('ui.users.saving'),
            'deleting' => __('ui.users.deleting'),
            'created' => __('ui.users.created'),
            'saved' => __('ui.users.saved'),
            'deleted' => __('ui.users.deleted'),
            'error' => __('ui.users.error'),
            'checkForm' => __('ui.users.check_form'),
            'serverError' => __('ui.users.server_error'),
            'detail' => __('ui.users.detail'),
            'editAction' => __('ui.users.edit'),
            'deleteAction' => __('ui.users.delete'),
            'contributor' => __('ui.users.contributor'),
            'editor' => __('ui.users.editor'),
            'admin' => __('ui.users.admin'),
        ]) }};

        // ============================================
        // CREATE Modal
        // ============================================
        function openCreateModal() {
            document.getElementById('modal-title').innerText = ui.add;
            document.getElementById('user-form').action = "{{ route('users.store') }}";
            document.getElementById('form-method').value = 'POST';
            document.getElementById('edit-id').value = '';
            document.getElementById('submit-btn').innerText = ui.save;
            document.getElementById('submit-btn').disabled = false;

            document.getElementById('input-name').value = '';
            document.getElementById('input-username').value = '';
            document.getElementById('input-email').value = '';
            document.getElementById('input-role').value = 'contributor';
            document.getElementById('input-password').value = '';
            document.getElementById('input-password').required = true;
            document.getElementById('password-required').classList.remove('hidden');
            document.getElementById('password-hint').classList.add('hidden');

            document.querySelectorAll('.form-error').forEach(el => el.remove());

            document.getElementById('user-form-modal').classList.remove('hidden');
        }

        // ============================================
        // EDIT Modal
        // ============================================
        function openEditModal(user) {
            document.getElementById('modal-title').innerText = ui.edit;
            document.getElementById('user-form').action = `/users/${user.id}`;
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('edit-id').value = user.id;
            document.getElementById('submit-btn').innerText = ui.update;
            document.getElementById('submit-btn').disabled = false;

            document.getElementById('input-name').value = user.name;
            document.getElementById('input-username').value = user.username;
            document.getElementById('input-email').value = user.email;
            document.getElementById('input-role').value = user.role || 'contributor';
            document.getElementById('input-password').value = '';
            document.getElementById('input-password').required = false;
            document.getElementById('password-required').classList.add('hidden');
            document.getElementById('password-hint').classList.remove('hidden');

            document.querySelectorAll('.form-error').forEach(el => el.remove());

            document.getElementById('user-form-modal').classList.remove('hidden');
        }

        // ============================================
        // Close Modal
        // ============================================
        function closeUserModal() {
            document.getElementById('user-form-modal').classList.add('hidden');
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
        document.getElementById('user-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const method = document.getElementById('form-method').value;
            const isEdit = method === 'PUT';
            const url = form.action;

            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerText = ui.saving;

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
                    closeUserModal();

                    if (isEdit) {
                        updateTableRow(data.data);
                        showFlashMessage('success', ui.saved);
                    } else {
                        addTableRow(data.data);
                        showFlashMessage('success', ui.created);
                    }
                } else {
                    showFlashMessage('error', data.message || ui.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);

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

                deleteBtn.disabled = false;
                deleteBtn.innerText = ui.delete;
            });
        });

        // ============================================
        // FUNGSI MANIPULASI TABEL
        // ============================================

        function addTableRow(data) {
            const tbody = document.getElementById('users-table-body');

            const emptyRow = document.getElementById('users-empty-row');
            if (emptyRow) {
                emptyRow.remove();
            }

            const row = document.createElement('tr');
            row.id = `users-row-${data.id}`;
            
            const badgeClass = `users-badge ${
                data.role === 'admin' ? 'users-badge-admin' :
                data.role === 'editor' ? 'users-badge-editor' :
                'users-badge-contributor'
            }`;

            row.innerHTML = `
                <td>
                    <div class="flex items-center gap-3">
                        <div class="users-avatar users-avatar-primary">
                            ${data.name.charAt(0)}
                        </div>
                        <div>
                            <span class="block text-white font-semibold">${data.name}</span>
                            <span class="text-xs text-slate-500">${data.email}</span>
                        </div>
                    </div>
                </td>
                <td class="text-slate-300">${data.username}</td>
                <td>
                    <span class="${badgeClass}">${ui[data.role] || data.role}</span>
                </td>
                <td class="text-right">
                    <div class="users-actions">
                        <a href="/users/${data.id}" class="btn-secondary text-xs px-3 py-1.5">
                            ${ui.detail}
                        </a>
                        <button type="button" onclick="openEditModal(${JSON.stringify(data).replace(/"/g, '&quot;')})" class="btn-secondary text-xs px-3 py-1.5">
                            ${ui.editAction}
                        </button>
                        <button type="button" onclick="openDeleteModal('/users/${data.id}', ${data.id})" class="btn-danger">
                            ${ui.delete}
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        }

        function updateTableRow(data) {
            const row = document.getElementById(`users-row-${data.id}`);
            if (!row) return;

            const cells = row.querySelectorAll('td');
            if (cells.length >= 4) {
                const badgeClass = `users-badge ${
                    data.role === 'admin' ? 'users-badge-admin' :
                    data.role === 'editor' ? 'users-badge-editor' :
                    'users-badge-contributor'
                }`;

                cells[0].innerHTML = `
                    <div class="flex items-center gap-3">
                        <div class="users-avatar users-avatar-primary">
                            ${data.name.charAt(0)}
                        </div>
                        <div>
                            <span class="block text-white font-semibold">${data.name}</span>
                            <span class="text-xs text-slate-500">${data.email}</span>
                        </div>
                    </div>
                `;
                cells[1].textContent = data.username;
                cells[2].innerHTML = `<span class="${badgeClass}">${ui[data.role] || data.role}</span>`;
                cells[3].innerHTML = `
                    <div class="users-actions">
                        <a href="/users/${data.id}" class="btn-secondary text-xs px-3 py-1.5">
                            ${ui.detail}
                        </a>
                        <button type="button" onclick="openEditModal(${JSON.stringify(data).replace(/"/g, '&quot;')})" class="btn-secondary text-xs px-3 py-1.5">
                            ${ui.editAction}
                        </button>
                        <button type="button" onclick="openDeleteModal('/users/${data.id}', ${data.id})" class="btn-danger">
                            ${ui.delete}
                        </button>
                    </div>
                `;
            }
        }

        function removeTableRow(id) {
            const row = document.getElementById(`users-row-${id}`);
            if (row) {
                row.remove();

                const tbody = document.getElementById('users-table-body');
                const rows = tbody.querySelectorAll('tr');
                if (rows.length === 0) {
                    tbody.innerHTML = `
                        <tr id="users-empty-row">
                            <td colspan="4" class="users-empty">
                                {{ __('ui.users.empty') }}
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
            const className = type === 'success' ? 'users-flash-success' : 'users-flash-error';
            const icon = type === 'success' ? '✅' : '❌';

            if (flashTimeout) {
                clearTimeout(flashTimeout);
            }

            container.innerHTML = `
                <div class="${className}">
                    <span>${icon}</span>
                    <span>${message}</span>
                </div>
            `;

            flashTimeout = setTimeout(() => {
                container.innerHTML = '';
                flashTimeout = null;
            }, 5000);
        }

        @if(session('success'))
            showFlashMessage('success', '{{ session('success') }}');
        @endif

        @if(session('error'))
            showFlashMessage('error', '{{ session('error') }}');
        @endif

        // ============================================
        // FUNGSI MODAL LOGOUT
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

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modal = document.getElementById('logout-modal');
                if (modal && !modal.classList.contains('hidden')) {
                    closeLogoutModal();
                }
                const userModal = document.getElementById('user-form-modal');
                if (userModal && !userModal.classList.contains('hidden')) {
                    closeUserModal();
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