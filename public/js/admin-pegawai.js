class PegawaiApiClient {
    constructor(config, csrfToken) {
        this.config = config;
        this.csrfToken = csrfToken;
    }

    async requestJson(url, options = {}) {
        const headers = {
            'X-CSRF-TOKEN': this.csrfToken,
            Accept: 'application/json',
            ...(options.headers || {}),
        };

        const response = await fetch(url, { ...options, headers });
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        const contentType = response.headers.get('content-type') || '';
        if (!contentType.includes('application/json')) {
            throw new Error('Response bukan JSON format');
        }

        return response.json();
    }

    async postJson(url, payload) {
        return this.requestJson(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
    }

    async postForm(url, formData) {
        return this.requestJson(url, {
            method: 'POST',
            body: formData,
        });
    }
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function showSuccessAndReload(message) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: message,
        confirmButtonColor: '#2563eb',
    }).then(() => {
        window.location.reload();
    });
}

function showErrorAlert(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: message,
        confirmButtonColor: '#2563eb',
    });
}

class RoleManager {
    constructor(api, config) {
        this.api = api;
        this.config = config;
    }

    openCreateModal() {
        Swal.fire({
            title: 'Tambah Role Baru',
            html: `
                <form id="formTambahRole" class="space-y-4 text-left">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Role *</label>
                        <input type="text" name="nama_role" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm role-name-input">
                        <div class="text-xs mt-1 role-name-feedback"></div>
                    </div>
                </form>
            `,
            width: '500px',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#6b7280',
            showLoaderOnConfirm: true,
            didOpen: () => {
                const input = document.querySelector('.role-name-input');
                const feedback = document.querySelector('.role-name-feedback');
                input?.addEventListener('blur', () => {
                    const name = input.value.trim();
                    if (name) {
                        this.checkRoleName(name, null, feedback);
                    } else if (feedback) {
                        feedback.textContent = '';
                    }
                });
            },
            preConfirm: () => {
                const form = document.getElementById('formTambahRole');
                const formData = new FormData(form);
                const roleName = form.querySelector('input[name="nama_role"]').value.trim();

                if (!roleName) {
                    Swal.showValidationMessage('Nama role wajib diisi');
                    return false;
                }

                return this.api.postForm(this.config.routes.rolesStore, formData)
                    .then((data) => {
                        if (!data.success) throw new Error(data.message || 'Terjadi kesalahan');
                        return data;
                    })
                    .catch((error) => {
                        Swal.showValidationMessage(`Gagal: ${error.message}`);
                    });
            },
            allowOutsideClick: () => !Swal.isLoading(),
        }).then((result) => {
            if (result.isConfirmed) showSuccessAndReload('Role berhasil ditambahkan');
        });
    }

    openEditModal(roleId, roleName) {
        Swal.fire({
            title: 'Edit Role',
            html: `
                <form id="formEditRole" class="space-y-4 text-left">
                    <input type="hidden" name="id" value="${escapeHtml(roleId)}">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Role *</label>
                        <input type="text" name="nama_role" value="${escapeHtml(roleName)}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm role-name-input-edit">
                        <div class="text-xs mt-1 role-name-feedback-edit"></div>
                    </div>
                </form>
            `,
            width: '500px',
            showCancelButton: true,
            confirmButtonText: 'Update',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#6b7280',
            showLoaderOnConfirm: true,
            didOpen: () => {
                const input = document.querySelector('.role-name-input-edit');
                const feedback = document.querySelector('.role-name-feedback-edit');
                input?.addEventListener('blur', () => {
                    const newName = input.value.trim();
                    if (newName && newName !== roleName) {
                        this.checkRoleName(newName, roleId, feedback);
                    } else if (feedback) {
                        feedback.textContent = '';
                    }
                });
            },
            preConfirm: () => {
                const form = document.getElementById('formEditRole');
                const formData = new FormData(form);
                formData.set('_method', 'PUT');
                const newName = form.querySelector('input[name="nama_role"]').value.trim();

                if (!newName) {
                    Swal.showValidationMessage('Nama role wajib diisi');
                    return false;
                }

                return this.api.postForm(`${this.config.baseUrlRoles}/${roleId}`, formData)
                    .then((data) => {
                        if (!data.success) throw new Error(data.message || 'Terjadi kesalahan');
                        return data;
                    })
                    .catch((error) => {
                        Swal.showValidationMessage(`Gagal: ${error.message}`);
                    });
            },
            allowOutsideClick: () => !Swal.isLoading(),
        }).then((result) => {
            if (result.isConfirmed) showSuccessAndReload('Role berhasil diupdate');
        });
    }

    confirmDelete(roleId, roleName) {
        Swal.fire({
            title: 'Hapus Role?',
            html: `Anda yakin ingin menghapus role <b>${escapeHtml(roleName)}</b>?<br>
                   <span class="text-sm text-gray-500">Semua pegawai dengan role ini akan kehilangan akses</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
        }).then((result) => {
            if (!result.isConfirmed) return;

            this.api.requestJson(`${this.config.baseUrlRoles}/${roleId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-HTTP-Method-Override': 'DELETE',
                },
                body: JSON.stringify({ _method: 'DELETE' }),
            })
                .then((data) => {
                    if (data.success) {
                        showSuccessAndReload('Role berhasil dihapus');
                    } else {
                        showErrorAlert(data.message || 'Gagal menghapus role');
                    }
                })
                .catch(() => showErrorAlert('Terjadi kesalahan saat menghapus role'));
        });
    }

    async checkRoleName(roleName, roleId, feedbackEl) {
        if (!feedbackEl) return;

        try {
            const data = await this.api.postJson(this.config.routes.rolesCheckName, {
                nama_role: roleName,
                id: roleId,
            });
            feedbackEl.textContent = data.available ? 'Nama role tersedia' : 'Nama role sudah digunakan';
            feedbackEl.className = `text-xs mt-1 ${data.available ? 'text-green-600' : 'text-red-600'}`;
        } catch (error) {
            feedbackEl.textContent = 'Error cek nama role';
            feedbackEl.className = 'text-xs mt-1 text-red-600';
        }
    }
}

class PegawaiManager {
    constructor(api, config) {
        this.api = api;
        this.config = config;
    }

    buildTimKerjaOptions(selectedId = null) {
        return this.config.timkerja
            .map((tk) => {
                const selected = String(tk.id_timker) === String(selectedId ?? '') ? 'selected' : '';
                return `<option value="${escapeHtml(tk.id_timker)}" ${selected}>${escapeHtml(tk.nama_timker)}</option>`;
            })
            .join('');
    }

    buildRoleOptions(selectedRoleIds = []) {
        const selectedSet = new Set(selectedRoleIds.map(Number));
        return this.config.roles
            .map((role) => {
                const selected = selectedSet.has(Number(role.id_role)) ? 'selected' : '';
                return `<option value="${escapeHtml(role.id_role)}" ${selected}>${escapeHtml(role.nama_role)}</option>`;
            })
            .join('');
    }

    buildFormHtml(mode, pegawai = {}) {
        const isEdit = mode === 'edit';
        const formId = isEdit ? 'formEdit' : 'formTambah';
        const roleSelectId = isEdit ? 'edit_roles_select' : 'tambah_roles_select';
        const timkerSelectId = isEdit ? 'edit_id_timker' : 'tambah_id_timker';
        const roleIds = Array.isArray(pegawai.roles) ? pegawai.roles.map((r) => r.id_role) : [];

        return `
            <form id="${formId}" class="space-y-4 text-left">
                ${isEdit ? `<input type="hidden" name="id" value="${escapeHtml(pegawai.id_pegawai)}">` : ''}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="nama_lengkap" value="${escapeHtml(pegawai.nama_lengkap || '')}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIP (18 digit) *</label>
                        <input type="text" name="nip" value="${escapeHtml(pegawai.nip || '')}" required maxlength="18"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm nip-input-${mode}">
                        <div class="text-xs mt-1 nip-feedback-${mode}"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="${escapeHtml(pegawai.email || '')}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm email-input-${mode}">
                        <div class="text-xs mt-1 email-feedback-${mode}"></div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
                        <input type="text" name="no_hp" value="${escapeHtml(pegawai.no_hp || '')}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tim Kerja *</label>
                    <select name="id_timker" id="${timkerSelectId}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                        <option value="">Pilih Tim Kerja</option>
                        ${this.buildTimKerjaOptions(pegawai.id_timker)}
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                    <select name="roles[]" id="${roleSelectId}" multiple
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white h-32">
                        ${this.buildRoleOptions(roleIds)}
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Tahan Ctrl/Cmd untuk memilih multiple role</p>
                </div>
            </form>
        `;
    }

    openCreateModal() {
        Swal.fire({
            title: 'Tambah Pegawai Baru',
            html: this.buildFormHtml('tambah'),
            width: '700px',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#6b7280',
            showLoaderOnConfirm: true,
            didOpen: () => this.setupValidation('tambah'),
            preConfirm: () => {
                const form = document.getElementById('formTambah');
                const formData = new FormData(form);
                const roleSelect = form.querySelector('select[name="roles[]"]');
                const selectedRoles = Array.from(roleSelect.selectedOptions).map((opt) => opt.value);
                formData.delete('roles[]');
                formData.append('roles', JSON.stringify(selectedRoles));

                const nip = form.querySelector('input[name="nip"]').value;
                if (nip.length !== 18) {
                    Swal.showValidationMessage('NIP harus 18 digit angka');
                    return false;
                }

                return this.api.postForm(this.config.routes.pegawaiStore, formData)
                    .then((data) => {
                        if (!data.success) throw new Error(data.message || 'Terjadi kesalahan');
                        return data;
                    })
                    .catch((error) => {
                        Swal.showValidationMessage(`Gagal: ${error.message}`);
                    });
            },
            allowOutsideClick: () => !Swal.isLoading(),
        }).then((result) => {
            if (result.isConfirmed) showSuccessAndReload('Pegawai berhasil ditambahkan');
        });
    }

    async openEditModal(id) {
        try {
            const result = await this.api.requestJson(`${this.config.baseUrl}/${id}`);
            if (!result.success) {
                throw new Error(result.message || 'Gagal memuat data');
            }

            const pegawai = result.data;
            Swal.fire({
                title: 'Edit Data Pegawai',
                html: this.buildFormHtml('edit', pegawai),
                width: '700px',
                showCancelButton: true,
                confirmButtonText: 'Update',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                showLoaderOnConfirm: true,
                didOpen: () => {
                    const timKerjaSelect = document.getElementById('edit_id_timker');
                    if (timKerjaSelect && pegawai.id_timker) {
                        timKerjaSelect.value = pegawai.id_timker;
                    }
                    this.setupValidation('edit');
                },
                preConfirm: () => {
                    const form = document.getElementById('formEdit');
                    const formData = new FormData(form);
                    const roleSelect = form.querySelector('#edit_roles_select');
                    const selectedRoles = Array.from(roleSelect.selectedOptions).map((opt) => opt.value);

                    formData.delete('roles[]');
                    formData.append('roles', JSON.stringify(selectedRoles));
                    formData.append('_method', 'PUT');

                    return this.api.postForm(`${this.config.baseUrl}/${pegawai.id_pegawai}`, formData)
                        .then((data) => {
                            if (!data.success) throw new Error(data.message || 'Terjadi kesalahan');
                            return data;
                        })
                        .catch((error) => {
                            Swal.showValidationMessage(`Gagal: ${error.message}`);
                        });
                },
                allowOutsideClick: () => !Swal.isLoading(),
            }).then((result) => {
                if (result.isConfirmed) showSuccessAndReload('Data pegawai berhasil diupdate');
            });
        } catch (error) {
            showErrorAlert(error.message);
        }
    }

    async assignRole(pegawaiId, pegawaiNama) {
        try {
            const result = await this.api.requestJson(this.config.routes.rolesOptions);
            if (!result.success) {
                throw new Error('Gagal memuat data role');
            }

            const roleOptions = '<option value="">Pilih Role</option>' + result.data
                .map((role) => `<option value="${escapeHtml(role.id_role)}">${escapeHtml(role.nama_role)}</option>`)
                .join('');

            Swal.fire({
                title: 'Tambah Role ke Pegawai',
                html: `
                    <div class="space-y-4 text-left">
                        <div class="p-3 bg-blue-50 rounded-lg mb-4">
                            <p class="text-sm font-medium text-blue-800">Pegawai:</p>
                            <p class="text-lg font-semibold text-blue-900">${escapeHtml(pegawaiNama)}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Role *</label>
                            <select id="selectRoleForPegawai" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                                ${roleOptions}
                            </select>
                        </div>
                    </div>
                `,
                width: '500px',
                showCancelButton: true,
                confirmButtonText: 'Tambahkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    const selectedRoleId = document.getElementById('selectRoleForPegawai')?.value;
                    if (!selectedRoleId) {
                        Swal.showValidationMessage('Pilih role terlebih dahulu');
                        return false;
                    }

                    const formData = new FormData();
                    formData.append('id_role', selectedRoleId);

                    return this.api.postForm(`${this.config.baseUrl}/${pegawaiId}/assign-role`, formData)
                        .then((data) => {
                            if (!data.success) throw new Error(data.message || 'Terjadi kesalahan');
                            return data;
                        })
                        .catch((error) => {
                            Swal.showValidationMessage(`Gagal: ${error.message}`);
                        });
                },
                allowOutsideClick: () => !Swal.isLoading(),
            }).then((res) => {
                if (res.isConfirmed) showSuccessAndReload('Role berhasil ditambahkan ke pegawai');
            });
        } catch (error) {
            showErrorAlert(error.message);
        }
    }

    removeRole(pegawaiId, roleId, pegawaiNama, roleNama) {
        Swal.fire({
            title: 'Hapus Role dari Pegawai?',
            html: `Anda yakin ingin menghapus role <b>${escapeHtml(roleNama)}</b> dari <b>${escapeHtml(pegawaiNama)}</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
        }).then((result) => {
            if (!result.isConfirmed) return;

            const formData = new FormData();
            formData.append('id_role', roleId);

            this.api.postForm(`${this.config.baseUrl}/${pegawaiId}/remove-role`, formData)
                .then((data) => {
                    if (data.success) {
                        showSuccessAndReload('Role berhasil dihapus dari pegawai');
                    } else {
                        showErrorAlert(data.message || 'Gagal menghapus role');
                    }
                })
                .catch(() => showErrorAlert('Terjadi kesalahan saat menghapus role'));
        });
    }

    confirmDelete(id, nama) {
        Swal.fire({
            title: 'Hapus Pegawai?',
            html: `Anda yakin ingin menghapus <b>${escapeHtml(nama)}</b>?<br>
                   <span class="text-sm text-gray-500">Data yang dihapus tidak dapat dikembalikan</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
        }).then((result) => {
            if (!result.isConfirmed) return;

            this.api.requestJson(`${this.config.baseUrl}/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-HTTP-Method-Override': 'DELETE',
                },
                body: JSON.stringify({ _method: 'DELETE' }),
            })
                .then((data) => {
                    if (data.success) {
                        showSuccessAndReload('Pegawai berhasil dihapus');
                    } else {
                        showErrorAlert(data.message || 'Gagal menghapus pegawai');
                    }
                })
                .catch(() => showErrorAlert('Terjadi kesalahan saat menghapus'));
        });
    }

    setupValidation(mode) {
        const nipInput = document.querySelector(`.nip-input-${mode}`);
        const emailInput = document.querySelector(`.email-input-${mode}`);
        const nipFeedback = document.querySelector(`.nip-feedback-${mode}`);
        const emailFeedback = document.querySelector(`.email-feedback-${mode}`);

        nipInput?.addEventListener('input', () => {
            const nip = nipInput.value.replace(/\D/g, '');
            nipInput.value = nip;

            if (nip.length === 18) {
                this.checkFieldAvailability(
                    this.config.routes.checkNip,
                    { nip, id: mode === 'edit' ? document.querySelector('input[name="id"]')?.value : null },
                    nipFeedback,
                    'NIP tersedia',
                    'NIP sudah terdaftar',
                    'Error cek NIP'
                );
            } else if (nip.length > 0 && nipFeedback) {
                nipFeedback.textContent = 'NIP harus 18 digit';
                nipFeedback.className = 'text-xs mt-1 text-red-600';
            } else if (nipFeedback) {
                nipFeedback.textContent = '';
            }
        });

        emailInput?.addEventListener('blur', () => {
            const email = emailInput.value;
            if (email) {
                this.checkFieldAvailability(
                    this.config.routes.checkEmail,
                    { email, id: mode === 'edit' ? document.querySelector('input[name="id"]')?.value : null },
                    emailFeedback,
                    'Email tersedia',
                    'Email sudah terdaftar',
                    'Error cek email'
                );
            } else if (emailFeedback) {
                emailFeedback.textContent = '';
            }
        });
    }

    async checkFieldAvailability(url, payload, feedbackEl, okMsg, takenMsg, errMsg) {
        if (!feedbackEl) return;

        try {
            const data = await this.api.postJson(url, payload);
            feedbackEl.textContent = data.available ? okMsg : takenMsg;
            feedbackEl.className = `text-xs mt-1 ${data.available ? 'text-green-600' : 'text-red-600'}`;
        } catch (error) {
            feedbackEl.textContent = errMsg;
            feedbackEl.className = 'text-xs mt-1 text-red-600';
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const configEl = document.getElementById('pegawai-config');
    if (!configEl) return;

    const config = JSON.parse(configEl.textContent);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const api = new PegawaiApiClient(config, csrfToken);
    const roleManager = new RoleManager(api, config);
    const pegawaiManager = new PegawaiManager(api, config);

    window.openTambahRoleModal = () => roleManager.openCreateModal();
    window.editRole = (roleId, roleName) => roleManager.openEditModal(roleId, roleName);
    window.deleteRole = (roleId, roleName) => roleManager.confirmDelete(roleId, roleName);

    window.assignRoleToPegawai = (pegawaiId, pegawaiNama) => pegawaiManager.assignRole(pegawaiId, pegawaiNama);
    window.removeRoleFromPegawai = (pegawaiId, roleId, pegawaiNama, roleNama) => pegawaiManager.removeRole(pegawaiId, roleId, pegawaiNama, roleNama);
    window.openTambahModal = () => pegawaiManager.openCreateModal();
    window.openEditModal = (id) => pegawaiManager.openEditModal(id);
    window.confirmDelete = (id, nama) => pegawaiManager.confirmDelete(id, nama);
});
