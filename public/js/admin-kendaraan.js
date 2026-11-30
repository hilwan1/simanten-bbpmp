class ToastNotifier {
    show(type, message, duration = 3000) {
        const oldToast = document.getElementById('global-toast');
        if (oldToast) oldToast.remove();

        const palette = {
            success: { bg: 'bg-green-500', icon: 'fa-check-circle', title: 'Berhasil!' },
            error: { bg: 'bg-red-500', icon: 'fa-exclamation-circle', title: 'Error!' },
            warning: { bg: 'bg-yellow-500', icon: 'fa-exclamation-triangle', title: 'Peringatan!' },
            info: { bg: 'bg-blue-500', icon: 'fa-info-circle', title: 'Informasi' }
        };
        const config = palette[type] || palette.info;

        const toast = document.createElement('div');
        toast.id = 'global-toast';
        toast.className = 'fixed top-4 right-4 z-50 max-w-sm w-full transform transition-all duration-300 translate-x-full opacity-0';
        toast.innerHTML = `
            <div class="${config.bg} text-white rounded-lg shadow-xl overflow-hidden">
                <div class="p-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                                <i class="fas ${config.icon} text-lg"></i>
                            </div>
                        </div>
                        <div class="ml-3 flex-1">
                            <h4 class="font-semibold">${config.title}</h4>
                            <p class="text-sm opacity-90 mt-1">${this.escapeHtml(message)}</p>
                        </div>
                        <button type="button" onclick="closeToast()" class="ml-4 text-white opacity-70 hover:opacity-100 transition-opacity" aria-label="Tutup notifikasi">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="mt-3">
                        <div class="h-1 bg-white/30 rounded-full overflow-hidden">
                            <div class="h-full bg-white progress-bar" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
            toast.classList.add('translate-x-0', 'opacity-100');
        }, 10);

        const progressBar = toast.querySelector('.progress-bar');
        setTimeout(() => {
            if (progressBar) {
                progressBar.style.transition = `width ${duration}ms linear`;
                progressBar.style.width = '0%';
            }
        }, 50);

        toast.dataset.timeoutId = String(setTimeout(() => this.close(), duration));
    }

    close() {
        const toast = document.getElementById('global-toast');
        if (!toast) return;

        if (toast.dataset.timeoutId) {
            clearTimeout(parseInt(toast.dataset.timeoutId, 10));
        }

        toast.classList.remove('translate-x-0', 'opacity-100');
        toast.classList.add('translate-x-full', 'opacity-0');

        setTimeout(() => {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 300);
    }

    escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }
}

class DeleteConfirmationModal {
    constructor({ modalId, nameId, idElId, inputId, errorId, successId, confirmBtnId, requiredWord, onConfirm }) {
        this.modal = document.getElementById(modalId);
        this.nameEl = document.getElementById(nameId);
        this.idEl = idElId ? document.getElementById(idElId) : null;
        this.input = document.getElementById(inputId);
        this.errorEl = document.getElementById(errorId);
        this.successEl = document.getElementById(successId);
        this.confirmBtn = document.getElementById(confirmBtnId);
        this.requiredWord = requiredWord;
        this.onConfirm = onConfirm;
        this.targetId = null;

        this.bindEvents();
    }

    bindEvents() {
        if (!this.modal) return;

        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) this.close();
        });

        this.input?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (this.confirmBtn && !this.confirmBtn.disabled) {
                    this.confirm();
                }
            }
        });
    }

    open(id, name) {
        if (!id || !name || !this.modal || !this.nameEl || !this.input || !this.confirmBtn) return;

        this.targetId = id;
        this.nameEl.textContent = name;
        if (this.idEl) this.idEl.textContent = id;
        this.input.value = '';
        this.errorEl?.classList.add('hidden');
        this.successEl?.classList.add('hidden');

        this.setConfirmEnabled(false);
        this.modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        setTimeout(() => this.input.focus(), 100);
    }

    close() {
        this.modal?.classList.add('hidden');
        document.body.style.overflow = 'auto';
        this.targetId = null;
    }

    check() {
        const val = (this.input?.value || '').trim().toLowerCase();
        const matches = val === this.requiredWord;

        if (matches) {
            this.errorEl?.classList.add('hidden');
            this.successEl?.classList.remove('hidden');
        } else {
            this.errorEl?.classList.remove('hidden');
            this.successEl?.classList.add('hidden');
        }
        this.setConfirmEnabled(matches);
    }

    setConfirmEnabled(enabled) {
        if (!this.confirmBtn) return;
        this.confirmBtn.disabled = !enabled;
        this.confirmBtn.classList.toggle('opacity-50', !enabled);
        this.confirmBtn.classList.toggle('cursor-not-allowed', !enabled);
        this.confirmBtn.classList.toggle('opacity-100', enabled);
        this.confirmBtn.classList.toggle('cursor-pointer', enabled);
    }

    async confirm() {
        if (!this.targetId || !this.confirmBtn) return;
        const originalHtml = this.confirmBtn.innerHTML;
        this.confirmBtn.disabled = true;
        this.confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menghapus...';

        const ok = await this.onConfirm(this.targetId);
        if (!ok) {
            this.confirmBtn.disabled = false;
            this.confirmBtn.innerHTML = originalHtml;
        }
    }
}

class KendaraanModalManager {
    constructor(baseUrl, csrfToken, toast) {
        this.baseUrl = baseUrl;
        this.csrfToken = csrfToken;
        this.toast = toast;
        this.editModal = document.getElementById('editModal');
        this.editForm = document.getElementById('editForm');

        this.deleteModal = new DeleteConfirmationModal({
            modalId: 'deleteModal',
            nameId: 'delete_kendaraan_nama',
            idElId: null,
            inputId: 'confirm_text',
            errorId: 'confirm_error',
            successId: 'confirm_success',
            confirmBtnId: 'delete_confirm_btn',
            requiredWord: 'bmn',
            onConfirm: (id) => this.deleteKendaraan(id),
        });

        this.bindEvents();
    }

    bindEvents() {
        this.editModal?.addEventListener('click', (e) => {
            if (e.target === this.editModal) this.closeEdit();
        });

        this.editForm?.addEventListener('submit', (e) => this.handleEditSubmit(e));
    }

    async openEdit(id) {
        if (!this.editModal) return;

        try {
            this.editModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            const response = await fetch(`${this.baseUrl}/kendaraan/${id}/edit`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });

            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const result = await response.json();

            if (result.success && result.data) {
                const data = result.data;
                document.getElementById('edit_id').value = data.id_kendaraan;
                document.getElementById('edit_nama_kendaraan').value = data.nama_kendaraan;
                document.getElementById('edit_plat_nomor').value = data.plat_nomor;
                document.getElementById('edit_id_jenis').value = data.id_jenis;
                document.getElementById('edit_status').value = String(data.status);
                this.editForm.action = `${this.baseUrl}/kendaraan/${data.id_kendaraan}`;
            } else {
                this.toast.show('error', result.message || 'Gagal mengambil data kendaraan');
                this.closeEdit();
            }
        } catch (error) {
            this.toast.show('error', 'Terjadi kesalahan saat mengambil data kendaraan');
            this.closeEdit();
        }
    }

    closeEdit() {
        this.editModal?.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    async handleEditSubmit(e) {
        e.preventDefault();
        const formData = new FormData(this.editForm);
        formData.append('_method', 'PUT');

        const submitBtn = this.editForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';

        try {
            const response = await fetch(this.editForm.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            const result = await response.json();

            if (result.success) {
                this.toast.show('success', result.message || 'Data kendaraan berhasil diperbarui', 2000);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                this.closeEdit();
                setTimeout(() => window.location.reload(), 2000);
            } else {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                this.toast.show('error', result.message || 'Gagal menyimpan data');
            }
        } catch (error) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            this.toast.show('error', 'Terjadi kesalahan saat menyimpan data');
        }
    }

    async deleteKendaraan(id) {
        try {
            const response = await fetch(`${this.baseUrl}/kendaraan/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            const result = await response.json();

            if (result.success) {
                this.toast.show('success', result.message || 'Kendaraan berhasil dihapus', 2000);
                this.deleteModal.close();
                setTimeout(() => window.location.reload(), 1500);
                return true;
            }

            this.toast.show('error', result.message || 'Gagal menghapus kendaraan');
            return false;
        } catch (error) {
            this.toast.show('error', 'Terjadi kesalahan saat menghapus kendaraan');
            return false;
        }
    }
}

class SupirManager {
    constructor(baseUrl, csrfToken, toast) {
        this.baseUrl = baseUrl;
        this.csrfToken = csrfToken;
        this.toast = toast;
        this.currentPage = 1;
        this.perPage = 10;
        this.total = 0;
        this.data = [];
        this.searchTerm = '';
        this.isEditMode = false;
        this.originalId = '';
        this.searchTimeout = null;

        this.modal = document.getElementById('supirModal');
        this.form = document.getElementById('supirForm');
        this.searchInput = document.getElementById('supirSearch');

        this.deleteModal = new DeleteConfirmationModal({
            modalId: 'deleteSupirModal',
            nameId: 'delete_supir_nama',
            idElId: 'delete_supir_id',
            inputId: 'confirm_supir_text',
            errorId: 'confirm_supir_error',
            successId: 'confirm_supir_success',
            confirmBtnId: 'delete_supir_confirm_btn',
            requiredWord: 'hapus',
            onConfirm: (id) => this.deleteSupir(id),
        });

        this.bindEvents();
    }

    bindEvents() {
        this.modal?.addEventListener('click', (e) => {
            if (e.target === this.modal) this.close();
        });

        this.form?.addEventListener('submit', (e) => this.handleSubmit(e));

        this.searchInput?.addEventListener('input', () => {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => this.search(), 300);
        });

        document.getElementById('nama_supir_input')?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.form?.dispatchEvent(new Event('submit', { cancelable: true }));
            }
        });
    }

    open() {
        if (!this.modal) return;
        this.modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        this.resetForm();
        if (this.searchInput) this.searchInput.value = '';
        this.searchTerm = '';
        this.currentPage = 1;
        this.loadData();
    }

    close() {
        this.modal?.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    resetForm() {
        this.isEditMode = false;
        this.originalId = '';
        this.form?.reset();

        const formType = document.getElementById('form_type');
        if (formType) formType.value = 'supir';

        const supirId = document.getElementById('supir_id');
        if (supirId) supirId.value = '';

        document.getElementById('cancelEditBtn')?.classList.add('hidden');

        const submitText = document.getElementById('submitBtnText');
        if (submitText) submitText.textContent = 'Simpan';

        const namaInput = document.getElementById('nama_supir_input');
        if (namaInput) namaInput.placeholder = 'Masukkan nama lengkap supir';

        const submitBtn = document.getElementById('submitSupirBtn');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.className = 'bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg flex items-center justify-center gap-2 font-medium transition-colors duration-200 min-w-[120px]';
        }
    }

    edit(id, nama) {
        if (!id || !nama) {
            this.toast.show('error', 'Data tidak valid untuk diedit');
            return;
        }

        this.isEditMode = true;
        this.originalId = id;

        const namaInput = document.getElementById('nama_supir_input');
        const supirIdInput = document.getElementById('supir_id');
        if (namaInput) namaInput.value = nama;
        if (supirIdInput) supirIdInput.value = id;

        document.getElementById('cancelEditBtn')?.classList.remove('hidden');

        const submitText = document.getElementById('submitBtnText');
        if (submitText) submitText.textContent = 'Update';

        if (namaInput) {
            namaInput.placeholder = 'Edit nama supir';
            namaInput.focus();
        }
    }

    search() {
        this.searchTerm = (this.searchInput?.value || '').trim();
        this.currentPage = 1;
        this.loadData();
    }

    loadPage(direction) {
        const newPage = this.currentPage + direction;
        const totalPages = Math.ceil(this.total / this.perPage);
        if (newPage < 1 || newPage > totalPages) return;
        this.currentPage = newPage;
        this.renderTable();
    }

    async loadData() {
        try {
            this.setLoading(true);
            const query = this.searchTerm ? `?search=${encodeURIComponent(this.searchTerm)}` : '';
            const response = await fetch(`${this.baseUrl}/supir/list${query}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });

            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const result = await response.json();

            if (result.success && result.data) {
                this.data = result.data;
                this.total = this.data.length;
                this.renderTable();
            } else {
                this.showNoData();
            }
        } catch (error) {
            this.toast.show('error', 'Gagal memuat data supir');
            this.showNoData();
        } finally {
            this.setLoading(false);
        }
    }

    renderTable() {
        const tableBody = document.getElementById('supirTableBody');
        if (!tableBody) return;

        const startIndex = (this.currentPage - 1) * this.perPage;
        const pageData = this.data.slice(startIndex, Math.min(startIndex + this.perPage, this.total));

        if (pageData.length === 0) {
            this.showNoData();
            return;
        }

        tableBody.innerHTML = '';

        pageData.forEach((supir, index) => {
            const rowNumber = startIndex + index + 1;
            const supirId = String(supir.id || supir.id_supir || '');
            const supirNama = String(supir.nama_supir || supir.nama || '');

            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50 transition-colors duration-150';
            row.innerHTML = `
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">${rowNumber}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-user text-blue-600 text-sm"></i>
                        </div>
                        <span class="font-medium text-gray-900">${this.toast.escapeHtml(supirNama)}</span>
                    </div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                    <div class="flex items-center space-x-2">
                        <button type="button" data-action="edit"
                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-200">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </button>
                        <button type="button" data-action="delete"
                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 transition-colors duration-200">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                    </div>
                </td>
            `;

            row.querySelector('[data-action="edit"]')?.addEventListener('click', () => this.edit(supirId, supirNama));
            row.querySelector('[data-action="delete"]')?.addEventListener('click', () => this.deleteModal.open(supirId, supirNama));
            tableBody.appendChild(row);
        });

        this.updatePagination();
        document.getElementById('supirContainer')?.classList.remove('hidden');
        document.getElementById('supirNoData')?.classList.add('hidden');
    }

    updatePagination() {
        const totalPages = Math.ceil(this.total / this.perPage);
        const startIndex = (this.currentPage - 1) * this.perPage + 1;
        const endIndex = Math.min(startIndex + this.perPage - 1, this.total);

        document.getElementById('supirStart').textContent = startIndex;
        document.getElementById('supirEnd').textContent = endIndex;
        document.getElementById('supirTotal').textContent = this.total;
        document.getElementById('supirPageInfo').textContent = `Halaman ${this.currentPage}`;

        document.getElementById('supirPrevBtn').disabled = this.currentPage === 1;
        document.getElementById('supirNextBtn').disabled = this.currentPage === totalPages;

        document.getElementById('supirPagination')?.classList.toggle('hidden', this.total <= this.perPage);
    }

    setLoading(show) {
        const loading = document.getElementById('supirLoading');
        if (!loading) return;
        if (show) {
            loading.classList.remove('hidden');
            document.getElementById('supirContainer')?.classList.add('hidden');
            document.getElementById('supirNoData')?.classList.add('hidden');
        } else {
            loading.classList.add('hidden');
        }
    }

    showNoData() {
        document.getElementById('supirContainer')?.classList.add('hidden');
        document.getElementById('supirNoData')?.classList.remove('hidden');
        document.getElementById('supirPagination')?.classList.add('hidden');
    }

    async handleSubmit(e) {
        if (e.cancelable) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }

        const namaInput = document.getElementById('nama_supir_input');
        if (!namaInput) {
            this.toast.show('error', 'Input nama supir tidak ditemukan');
            return false;
        }

        const namaSupir = namaInput.value.trim();
        if (!namaSupir) {
            this.toast.show('error', 'Nama supir harus diisi');
            return false;
        }

        if (!this.csrfToken) {
            this.toast.show('error', 'CSRF token tidak ditemukan');
            return false;
        }

        const formData = new FormData();
        formData.append('_token', this.csrfToken);
        formData.append('type', 'supir');
        formData.append('nama_supir', namaSupir);

        let url;
        if (this.isEditMode && this.originalId) {
            url = `${this.baseUrl}/kendaraan/${this.originalId}`;
            formData.append('_method', 'PUT');
            formData.append('id_supir', this.originalId);
        } else {
            url = `${this.baseUrl}/kendaraan`;
            const autoId = `SP${Date.now()}${Math.floor(Math.random() * 1000)}`.substring(0, 20);
            formData.append('id_supir', autoId);
        }

        const submitBtn = document.getElementById('submitSupirBtn');
        const originalText = submitBtn?.innerHTML || 'Simpan';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
        }

        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const result = await response.json();
            if (result.success) {
                const defaultMsg = this.isEditMode ? 'Data supir berhasil diperbarui' : 'Supir berhasil ditambahkan';
                this.toast.show('success', result.message || defaultMsg, 2000);
                this.resetForm();
                this.loadData();
                setTimeout(() => document.getElementById('nama_supir_input')?.focus(), 100);
            } else {
                this.toast.show('error', result.message || 'Gagal menyimpan data supir');
            }
        } catch (err) {
            const msg = err.message.includes('NetworkError')
                ? 'Koneksi jaringan bermasalah. Periksa koneksi internet Anda.'
                : `Terjadi kesalahan: ${err.message}`;
            this.toast.show('error', msg);
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }

        return false;
    }

    async deleteSupir(id) {
        try {
            // POST + _method=DELETE keeps `type=supir` reliable in Laravel request parsing.
            const formData = new FormData();
            formData.append('_token', this.csrfToken);
            formData.append('_method', 'DELETE');
            formData.append('type', 'supir');

            const response = await fetch(`${this.baseUrl}/kendaraan/${id}`, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });

            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const result = await response.json();

            if (result.success) {
                this.toast.show('success', result.message || 'Supir berhasil dihapus', 2000);
                this.deleteModal.close();
                this.loadData();
                return true;
            }

            this.toast.show('error', result.message || 'Gagal menghapus supir');
            return false;
        } catch (error) {
            this.toast.show('error', 'Terjadi kesalahan saat menghapus supir');
            return false;
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const page = document.getElementById('kendaraan-page');
    const baseUrl = page?.dataset.baseUrl || '/admin';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const toast = new ToastNotifier();
    const kendaraanModal = new KendaraanModalManager(baseUrl, csrfToken, toast);
    const supirManager = new SupirManager(baseUrl, csrfToken, toast);

    // Close the topmost visible modal on Escape.
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const order = [
            { el: document.getElementById('deleteSupirModal'), close: () => supirManager.deleteModal.close() },
            { el: document.getElementById('deleteModal'), close: () => kendaraanModal.deleteModal.close() },
            { el: document.getElementById('editModal'), close: () => kendaraanModal.closeEdit() },
            { el: document.getElementById('supirModal'), close: () => supirManager.close() },
        ];
        const openModal = order.find((m) => m.el && !m.el.classList.contains('hidden'));
        if (openModal) openModal.close();
    });

    window.showToast = (type, message, duration) => toast.show(type, message, duration);
    window.closeToast = () => toast.close();

    window.openEditModal = (id) => kendaraanModal.openEdit(id);
    window.closeEditModal = () => kendaraanModal.closeEdit();
    window.openDeleteModal = (id, nama) => kendaraanModal.deleteModal.open(id, nama);
    window.closeDeleteModal = () => kendaraanModal.deleteModal.close();
    window.checkConfirmation = () => kendaraanModal.deleteModal.check();
    window.processDelete = () => kendaraanModal.deleteModal.confirm();

    window.openSupirModal = () => supirManager.open();
    window.closeSupirModal = () => supirManager.close();
    window.resetSupirForm = () => supirManager.resetForm();
    window.editSupir = (id, nama) => supirManager.edit(id, nama);
    window.searchSupir = () => supirManager.search();
    window.loadSupirPage = (dir) => supirManager.loadPage(dir);
    window.loadSupirData = () => supirManager.loadData();
    window.openDeleteSupirModal = (id, nama) => supirManager.deleteModal.open(id, nama);
    window.closeDeleteSupirModal = () => supirManager.deleteModal.close();
    window.checkSupirConfirmation = () => supirManager.deleteModal.check();
    window.processDeleteSupir = () => supirManager.deleteModal.confirm();
});
