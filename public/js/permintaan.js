function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

class ToastNotifier {
    show(type, message) {
        const isSuccess = type === 'success';
        const palette = isSuccess
            ? 'bg-green-50 border-green-200 text-green-700'
            : 'bg-red-50 border-red-200 text-red-700';
        const icon = isSuccess
            ? 'fa-check-circle text-green-500'
            : 'fa-exclamation-circle text-red-500';

        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 ${palette} border px-4 py-3 rounded-lg shadow-lg z-50 flex items-center animate-slideIn`;
        toast.innerHTML = `
            <div class="flex items-center">
                <div class="flex-shrink-0 mr-3">
                    <i class="fas ${icon}"></i>
                </div>
                <div>
                    <p class="text-sm">${escapeHtml(message)}</p>
                </div>
            </div>
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.remove('animate-slideIn');
            toast.classList.add('animate-slideOut');
            setTimeout(() => {
                if (toast.parentNode) document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }

    success(message) {
        this.show('success', message);
    }

    error(message) {
        this.show('error', message);
    }
}

class PegawaiSelector {
    constructor(csrfToken, onPegawaiChange) {
        this.csrfToken = csrfToken;
        this.onPegawaiChange = onPegawaiChange;
        this.unitKerjaEl = document.getElementById('unit-kerja');
        this.pegawaiEl = document.getElementById('nama-pegawai');
        this.nipEl = document.getElementById('nip-pemohon');
        this.emailEl = document.getElementById('email-pemohon');
        this.nohpEl = document.getElementById('nohp-pemohon');
        this.hiddenPegawaiIdEl = document.getElementById('id_pegawai');

        this.selectedTimKerjaId = sessionStorage.getItem('selected_timkerja') || null;
        this.selectedPegawaiId = sessionStorage.getItem('selected_pegawai') || null;

        this.bindEvents();
        this.restoreFromSession();
    }

    bindEvents() {
        this.unitKerjaEl?.addEventListener('change', () => {
            const timKerjaId = this.unitKerjaEl.value;
            if (timKerjaId) {
                this.selectedTimKerjaId = timKerjaId;
                sessionStorage.setItem('selected_timkerja', timKerjaId);
                this.loadPegawaiByTimKerja(timKerjaId);
                this.resetPegawaiData();
            } else {
                this.selectedTimKerjaId = null;
                sessionStorage.removeItem('selected_timkerja');
                if (this.pegawaiEl) {
                    this.pegawaiEl.innerHTML = '<option value="">Pilih Pegawai</option>';
                    this.pegawaiEl.disabled = true;
                }
                this.resetPegawaiData();
            }
        });

        this.pegawaiEl?.addEventListener('change', () => {
            const pegawaiId = this.pegawaiEl.value;
            if (pegawaiId) {
                this.selectedPegawaiId = pegawaiId;
                sessionStorage.setItem('selected_pegawai', pegawaiId);
                this.updatePegawaiData(pegawaiId);
                this.saveSessionToServer(this.selectedTimKerjaId, pegawaiId);
            } else {
                sessionStorage.removeItem('selected_pegawai');
                this.resetPegawaiData();
            }
            this.onPegawaiChange();
        });
    }

    restoreFromSession() {
        if (this.selectedTimKerjaId && this.unitKerjaEl) {
            this.unitKerjaEl.value = this.selectedTimKerjaId;
            this.loadPegawaiByTimKerja(this.selectedTimKerjaId);
        }

        if (this.selectedPegawaiId) {
            setTimeout(() => {
                if (this.pegawaiEl) {
                    this.pegawaiEl.value = this.selectedPegawaiId;
                    this.updatePegawaiData(this.selectedPegawaiId);
                    this.onPegawaiChange();
                }
            }, 500);
        }
    }

    async loadPegawaiByTimKerja(timKerjaId) {
        if (!this.pegawaiEl) return;

        this.pegawaiEl.innerHTML = '<option value="">Memuat data...</option>';
        this.pegawaiEl.disabled = true;

        try {
            const response = await fetch(`/permintaan/api/pegawai-by-timkerja/${encodeURIComponent(timKerjaId)}`);
            const data = await response.json();

            if (!data.success) {
                this.pegawaiEl.innerHTML = '<option value="">Gagal load data</option>';
                return;
            }

            if (data.count === 0 || data.data.length === 0) {
                this.pegawaiEl.innerHTML = '<option value="">-- Tidak ada PJ Permintaan Barang --</option>';
                return;
            }

            this.pegawaiEl.innerHTML = '<option value="">Pilih Nama Pegawai (PJ)</option>';
            data.data.forEach((pegawai) => {
                const option = document.createElement('option');
                option.value = pegawai.id_pegawai;
                option.textContent = `${pegawai.nama_lengkap} - ${pegawai.nip}`;
                option.setAttribute('data-nama', pegawai.nama_lengkap);
                option.setAttribute('data-nip', pegawai.nip || '');
                option.setAttribute('data-email', pegawai.email || '');
                option.setAttribute('data-no_hp', pegawai.no_hp || '');
                this.pegawaiEl.appendChild(option);
            });
            this.pegawaiEl.disabled = false;

            if (this.selectedPegawaiId) {
                this.pegawaiEl.value = this.selectedPegawaiId;
                this.updatePegawaiData(this.selectedPegawaiId);
                this.onPegawaiChange();
            }
        } catch (error) {
            this.pegawaiEl.innerHTML = '<option value="">Error loading data</option>';
        }
    }

    updatePegawaiData(pegawaiId) {
        if (!this.pegawaiEl) return;
        const selectedOption = this.pegawaiEl.options[this.pegawaiEl.selectedIndex];

        if (selectedOption && selectedOption.value === String(pegawaiId)) {
            if (this.nipEl) this.nipEl.value = selectedOption.getAttribute('data-nip') || '';
            if (this.emailEl) this.emailEl.value = selectedOption.getAttribute('data-email') || '';
            if (this.nohpEl) this.nohpEl.value = selectedOption.getAttribute('data-no_hp') || '';
            if (this.hiddenPegawaiIdEl) this.hiddenPegawaiIdEl.value = pegawaiId;
        }
    }

    resetPegawaiData() {
        if (this.nipEl) this.nipEl.value = '';
        if (this.emailEl) this.emailEl.value = '';
        if (this.nohpEl) this.nohpEl.value = '';
        if (this.hiddenPegawaiIdEl) this.hiddenPegawaiIdEl.value = '';
        this.selectedPegawaiId = null;
    }

    async saveSessionToServer(timKerjaId, pegawaiId) {
        try {
            await fetch('/permintaan/set-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
                body: JSON.stringify({
                    id_timker: timKerjaId,
                    id_pegawai: pegawaiId,
                }),
            });
        } catch (error) {
            // Keep silent; sessionStorage already preserves the UI selection.
        }
    }

    getSummaryInfo() {
        const namaRaw = this.pegawaiEl?.options[this.pegawaiEl.selectedIndex]?.text || '';
        const unitKerja = this.unitKerjaEl?.options[this.unitKerjaEl.selectedIndex]?.text || '';
        return {
            idPegawai: this.selectedPegawaiId,
            namaPemohon: namaRaw.split(' - ')[0],
            nipPemohon: this.nipEl?.value || '',
            unitKerja,
        };
    }

    clearSessionSelection() {
        sessionStorage.removeItem('selected_timkerja');
        sessionStorage.removeItem('selected_pegawai');
    }
}

class BarangCatalog {
    constructor(csrfToken, toast, onSelectBarang) {
        this.csrfToken = csrfToken;
        this.toast = toast;
        this.onSelectBarang = onSelectBarang;

        this.kategoriEl = document.getElementById('kategori-barang');
        this.searchInput = document.getElementById('search-barang');
        this.searchLoading = document.getElementById('search-loading');
        this.daftarBarang = document.getElementById('daftar-barang');
        this.listBarang = document.getElementById('list-barang');

        this.kategoriSaatIni = sessionStorage.getItem('kategori_terpilih') || '';
        this.searchKeyword = sessionStorage.getItem('search_keyword') || '';
        this.debounceTimer = null;

        this.bindEvents();
        this.restoreState();
    }

    bindEvents() {
        this.kategoriEl?.addEventListener('change', () => {
            const val = this.kategoriEl.value;
            if (val) {
                if (this.searchInput) {
                    this.searchInput.disabled = false;
                    this.searchInput.focus();
                    this.searchInput.value = '';
                }
                this.kategoriSaatIni = val;
                this.searchKeyword = '';
                sessionStorage.setItem('kategori_terpilih', val);
                sessionStorage.setItem('search_keyword', '');
                this.loadByKategori(val);
            } else {
                this.clearSelection();
            }
        });

        this.searchInput?.addEventListener('input', () => {
            clearTimeout(this.debounceTimer);
            const kategori = this.kategoriEl?.value || '';
            const keyword = this.searchInput.value.trim();
            this.searchKeyword = keyword;
            sessionStorage.setItem('search_keyword', keyword);

            if (kategori && keyword.length >= 2) {
                this.debounceTimer = setTimeout(() => this.search(kategori, keyword), 500);
            } else if (kategori && keyword.length === 0) {
                this.searchKeyword = '';
                sessionStorage.setItem('search_keyword', '');
                this.loadByKategori(kategori);
            } else {
                this.hide();
            }
        });

        this.listBarang?.addEventListener('click', (e) => {
            const item = e.target.closest('.barang-item');
            if (!item) return;

            if (item.dataset.tersedia !== 'true') {
                this.toast.error('Barang tidak tersedia, tidak dapat dipilih');
                return;
            }

            this.onSelectBarang({
                id: item.dataset.id,
                kode: item.dataset.kode,
                nama: item.dataset.nama,
                satuan: item.dataset.satuan,
                stock: parseInt(item.dataset.stock, 10),
            });
        });
    }

    restoreState() {
        if (!this.kategoriSaatIni || !this.kategoriEl) return;

        this.kategoriEl.value = this.kategoriSaatIni;
        if (this.searchInput) {
            this.searchInput.disabled = false;
            if (this.searchKeyword) {
                this.searchInput.value = this.searchKeyword;
            }
        }

        setTimeout(() => this.showCurrent(), 100);
    }

    async loadByKategori(kategoriId) {
        this.searchLoading?.classList.remove('hidden');
        try {
            const response = await fetch(`/permintaan/api/barang-by-kategori/${encodeURIComponent(kategoriId)}`);
            const data = await response.json();
            if (data.success) this.renderResults(data.data);
        } finally {
            this.searchLoading?.classList.add('hidden');
        }
    }

    async search(kategoriId, keyword) {
        this.searchLoading?.classList.remove('hidden');
        try {
            const response = await fetch('/permintaan/api/search-barang', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
                body: JSON.stringify({ kategori: kategoriId, search: keyword }),
            });
            const data = await response.json();
            if (data.success) this.renderResults(data.data);
        } finally {
            this.searchLoading?.classList.add('hidden');
        }
    }

    renderResults(hasil) {
        if (!this.listBarang || !this.daftarBarang) return;

        if (hasil.length === 0) {
            this.listBarang.innerHTML = '<div class="text-center text-gray-500 py-4">Tidak ada barang ditemukan</div>';
            this.daftarBarang.classList.remove('hidden');
            return;
        }

        this.listBarang.innerHTML = hasil.map((barang) => {
            const stok = parseInt(barang.stock || 0, 10);
            const tersedia = stok > 0;
            const kelasBorder = tersedia ? 'border-gray-200 hover:border-blue-500' : 'border-red-300';
            const kelasBg = tersedia ? 'bg-white' : 'bg-red-50';
            const indikatorStok = tersedia
                ? '<span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded">Tersedia</span>'
                : '<span class="text-xs text-red-600 bg-red-100 px-2 py-1 rounded">Tidak Tersedia</span>';

            return `
                <div class="${kelasBg} p-3 rounded-lg border ${kelasBorder} cursor-pointer transition duration-200 barang-item"
                     data-id="${escapeHtml(barang.id || barang.id_barang)}"
                     data-kode="${escapeHtml(barang.kode_barang)}"
                     data-nama="${escapeHtml(barang.nama_barang)}"
                     data-satuan="${escapeHtml(barang.satuan || '-')}"
                     data-stock="${stok}"
                     data-tersedia="${tersedia}">
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <div class="font-medium text-gray-900">${escapeHtml(barang.nama_barang)}</div>
                            <div class="text-sm text-gray-600">Kode: ${escapeHtml(barang.kode_barang)}</div>
                        </div>
                        <div class="text-right ml-4">
                            <div class="text-sm text-gray-500 mb-1">${escapeHtml(barang.satuan || '-')}</div>
                            ${indikatorStok}
                        </div>
                    </div>
                    ${!tersedia ? '<div class="mt-2 text-xs text-red-500 italic">Barang tidak dapat ditambahkan ke permintaan</div>' : ''}
                </div>
            `;
        }).join('');

        this.daftarBarang.classList.remove('hidden');
    }

    showCurrent() {
        if (!this.kategoriSaatIni) return;
        if (this.searchKeyword) {
            this.search(this.kategoriSaatIni, this.searchKeyword);
        } else {
            this.loadByKategori(this.kategoriSaatIni);
        }
    }

    hide() {
        this.daftarBarang?.classList.add('hidden');
    }

    clearSelection() {
        if (this.kategoriEl) this.kategoriEl.value = '';
        if (this.searchInput) {
            this.searchInput.value = '';
            this.searchInput.disabled = true;
        }
        this.kategoriSaatIni = '';
        this.searchKeyword = '';
        sessionStorage.removeItem('kategori_terpilih');
        sessionStorage.removeItem('search_keyword');
        this.hide();
    }
}

class PermintaanCart {
    constructor(toast, onChange) {
        this.toast = toast;
        this.onChange = onChange;
        this.items = [];
        this.barangDipilih = null;

        this.formJumlah = document.getElementById('form-jumlah');
        this.namaDipilihEl = document.getElementById('nama-barang-dipilih');
        this.kodeDipilihEl = document.getElementById('kode-barang-dipilih');
        this.satuanEl = document.getElementById('satuan-barang');
        this.jumlahEl = document.getElementById('jumlah-barang');
        this.tbody = document.getElementById('tabel-permintaan');
        this.emptyState = document.getElementById('empty-state');
    }

    selectBarang(barang) {
        if (barang.stock <= 0) {
            this.toast.error('Barang tidak tersedia, tidak dapat dipilih');
            return;
        }

        this.barangDipilih = barang;
        if (this.namaDipilihEl) this.namaDipilihEl.textContent = barang.nama;
        if (this.kodeDipilihEl) this.kodeDipilihEl.textContent = `(${barang.kode})`;
        if (this.satuanEl) this.satuanEl.value = barang.satuan;
        if (this.jumlahEl) {
            this.jumlahEl.value = '';
            this.jumlahEl.max = barang.stock;
            this.jumlahEl.placeholder = 'Min: 1';
        }
        this.formJumlah?.classList.remove('hidden');
    }

    cancelSelection() {
        this.barangDipilih = null;
        this.formJumlah?.classList.add('hidden');
    }

    addSelected(pegawaiId) {
        if (!pegawaiId) {
            this.toast.error('Silakan pilih pegawai terlebih dahulu');
            return false;
        }

        if (!this.barangDipilih) return false;

        const jumlah = parseInt(this.jumlahEl?.value || '0', 10);
        const stockTersedia = this.barangDipilih.stock;

        if (!jumlah || jumlah < 1) {
            this.toast.error('Masukkan jumlah yang valid');
            return false;
        }

        if (jumlah > stockTersedia) {
            this.toast.error('Jumlah melebihi stok tersedia.');
            return false;
        }

        const existing = this.items.find((item) => item.kode === this.barangDipilih.kode);
        if (existing) {
            const nextTotal = existing.jumlah + jumlah;
            if (nextTotal > stockTersedia) {
                this.toast.error(`Total jumlah barang "${this.barangDipilih.nama}" melebihi stok tersedia`);
                return false;
            }
            existing.jumlah = nextTotal;
            this.toast.success(`Jumlah barang "${this.barangDipilih.nama}" diperbarui menjadi ${nextTotal}`);
        } else {
            this.items.push({ ...this.barangDipilih, jumlah });
            this.toast.success('Barang berhasil ditambahkan ke daftar permintaan');
        }

        this.cancelSelection();
        this.renderTable();
        this.onChange();
        return true;
    }

    removeAt(index) {
        const barang = this.items[index];
        if (!barang) return;

        if (!confirm(`Apakah Anda yakin ingin menghapus "${barang.nama}" dari daftar permintaan?`)) {
            return;
        }

        this.items.splice(index, 1);
        this.renderTable();
        this.onChange();
        this.toast.success(`"${barang.nama}" berhasil dihapus dari daftar permintaan`);
    }

    clear() {
        this.items = [];
        this.cancelSelection();
        this.renderTable();
        this.onChange();
    }

    hasStockOverflow() {
        return this.items.some((item) => item.jumlah > item.stock);
    }

    renderTable() {
        if (!this.tbody || !this.emptyState) return;
        this.tbody.innerHTML = '';

        if (this.items.length === 0) {
            this.emptyState.style.display = '';
            this.tbody.appendChild(this.emptyState);
            return;
        }

        this.emptyState.style.display = 'none';

        this.items.forEach((barang, index) => {
            const melebihiStok = barang.jumlah > barang.stock;
            const kelasRow = melebihiStok
                ? 'border-b border-red-200 bg-red-50 hover:bg-red-100'
                : 'border-b border-gray-200 hover:bg-gray-50';

            const row = document.createElement('tr');
            row.className = kelasRow;
            row.innerHTML = `
                <td class="px-6 py-4 text-sm text-gray-700">${escapeHtml(barang.kode)}</td>
                <td class="px-6 py-4 text-sm text-gray-700">
                    <div class="flex items-center">
                        <span>${escapeHtml(barang.nama)}</span>
                        ${melebihiStok ? '<span class="ml-2 text-xs text-red-600 bg-red-100 px-2 py-1 rounded">Melebihi stok!</span>' : ''}
                    </div>
                </td>
                <td class="px-6 py-4 text-sm">
                    <div class="flex flex-col">
                        <span class="${melebihiStok ? 'text-red-600 font-medium' : 'text-gray-700'}">${barang.jumlah}</span>
                        <span class="text-xs text-gray-500">Stok tersedia</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">${escapeHtml(barang.satuan)}</td>
                <td class="px-6 py-4 text-sm">
                    <button type="button" class="text-red-600 hover:text-red-800 hapus-barang" data-index="${index}" aria-label="Hapus barang">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;

            row.querySelector('.hapus-barang')?.addEventListener('click', () => this.removeAt(index));
            this.tbody.appendChild(row);
        });
    }
}

class PermintaanModalFlow {
    constructor(csrfToken, toast, onSuccessReset) {
        this.csrfToken = csrfToken;
        this.toast = toast;
        this.onSuccessReset = onSuccessReset;
        this.tempData = null;
        this.submitButton = null;

        this.modal1 = document.getElementById('modal-verifikasi1');
        this.modal2 = document.getElementById('modal-verifikasi2');
        this.modalLoading = document.getElementById('modal-loading');
        this.modalSukses = document.getElementById('modal-sukses');
        this.modalError = document.getElementById('modal-error');
        this.alertSukses = document.getElementById('alert-sukses-tengah');

        this.bindEvents();
    }

    bindEvents() {
        document.getElementById('close-modal-verifikasi1')?.addEventListener('click', () => this.closeModal1());
        document.getElementById('lanjut-verifikasi2')?.addEventListener('click', () => this.goToModal2());
        document.getElementById('close-modal-verifikasi2')?.addEventListener('click', () => this.closeModal2());
        document.getElementById('kembali-verifikasi1')?.addEventListener('click', () => this.backToModal1());
        document.getElementById('submit-final-permintaan')?.addEventListener('click', () => this.submitFinal());
        document.getElementById('btn-alert-sukses-oke')?.addEventListener('click', () => this.closeSuccessAlert());

        this.modal1?.addEventListener('click', (e) => {
            if (e.target === this.modal1) this.closeModal1();
        });
        this.modal2?.addEventListener('click', (e) => {
            if (e.target === this.modal2) this.closeModal2();
        });
        this.modalError?.addEventListener('click', (e) => {
            if (e.target === this.modalError) this.closeErrorModal();
        });
        this.alertSukses?.addEventListener('click', (e) => {
            if (e.target === this.alertSukses) this.closeSuccessAlert();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            if (this.alertSukses && !this.alertSukses.classList.contains('hidden')) {
                this.closeSuccessAlert();
            } else if (this.modalError && !this.modalError.classList.contains('hidden')) {
                this.closeErrorModal();
            } else if (this.modal2 && !this.modal2.classList.contains('hidden')) {
                this.closeModal2();
            } else if (this.modal1 && !this.modal1.classList.contains('hidden')) {
                this.closeModal1();
            }
        });
    }

    openSummary(data, submitButton) {
        this.tempData = data;
        this.submitButton = submitButton;

        document.getElementById('modal-tanggal').textContent = this.formatTanggal(data.tanggal_permintaan);
        document.getElementById('modal-jumlah-barang').textContent = `${data.keranjangBarang.length} jenis barang`;
        document.getElementById('modal-nama-pemohon').textContent = data.nama_pemohon;
        document.getElementById('modal-unit-kerja').textContent = data.unit_kerja;

        const tbody = document.getElementById('modal-daftar-barang');
        if (tbody) {
            tbody.innerHTML = '';
            data.keranjangBarang.forEach((barang, index) => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                row.innerHTML = `
                    <td class="px-4 py-3 text-sm text-center text-gray-700">${index + 1}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(barang.kode)}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(barang.nama)}</td>
                    <td class="px-4 py-3 text-sm text-center text-gray-700">${barang.jumlah}</td>
                    <td class="px-4 py-3 text-sm text-center text-gray-700">${escapeHtml(barang.satuan)}</td>
                `;
                tbody.appendChild(row);
            });
        }

        this.modal1?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        setTimeout(() => document.getElementById('lanjut-verifikasi2')?.focus(), 100);
    }

    closeModal1() {
        this.modal1?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        this.tempData = null;
        this.resetSubmitButton();
    }

    goToModal2() {
        if (!this.tempData) return;
        this.modal1?.classList.add('hidden');

        document.getElementById('modal2-jumlah-barang').textContent = `${this.tempData.keranjangBarang.length} jenis barang`;
        document.getElementById('modal2-nama-pemohon').textContent = this.tempData.nama_pemohon;

        this.modal2?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        setTimeout(() => document.getElementById('submit-final-permintaan')?.focus(), 100);
    }

    backToModal1() {
        this.modal2?.classList.add('hidden');
        this.modal1?.classList.remove('hidden');
        setTimeout(() => document.getElementById('lanjut-verifikasi2')?.focus(), 100);
    }

    closeModal2() {
        this.modal2?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        this.tempData = null;
        this.resetSubmitButton();
    }

    resetSubmitButton() {
        if (!this.submitButton) return;
        this.submitButton.disabled = false;
        this.submitButton.innerHTML = 'Submit Permintaan';
        this.submitButton = null;
    }

    async submitFinal() {
        if (!this.tempData || !this.tempData.id_pegawai) {
            this.toast.error('Data pegawai tidak valid');
            this.closeModal2();
            return;
        }

        if (!this.tempData.keranjangBarang || this.tempData.keranjangBarang.length === 0) {
            this.toast.error('Tidak ada barang dalam permintaan');
            this.closeModal2();
            return;
        }

        const tempData = { ...this.tempData };
        this.modal2?.classList.add('hidden');
        this.modalLoading?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        if (this.submitButton) {
            this.submitButton.disabled = true;
            this.submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim...';
        }

        const payload = {
            _token: this.csrfToken,
            tanggal_permintaan: tempData.tanggal_permintaan,
            id_pegawai: tempData.id_pegawai,
            barang: tempData.keranjangBarang.map((item) => ({
                id: item.id,
                kode: item.kode,
                nama: item.nama,
                jumlah: parseInt(item.jumlah, 10),
                satuan: item.satuan,
            })),
        };

        try {
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 10000);

            const response = await fetch('/permintaan/submit', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(payload),
                signal: controller.signal,
            });
            clearTimeout(timeoutId);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            if (!data.success) {
                throw new Error(data.message || 'Gagal mengirim permintaan');
            }

            this.modalLoading?.classList.add('hidden');
            this.resetSubmitButton();
            this.onSuccessReset();
            this.openSuccessAlert();
            this.openSuccessModal(tempData, data);
            this.tempData = null;
        } catch (error) {
            this.modalLoading?.classList.add('hidden');
            this.resetSubmitButton();
            const message = error.name === 'AbortError'
                ? 'Timeout setelah 10 detik'
                : (error.message || 'Terjadi kesalahan saat mengirim permintaan');
            this.openErrorModal(message);
            this.tempData = null;
        }
    }

    openSuccessAlert() {
        this.alertSukses?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    closeSuccessAlert() {
        this.alertSukses?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    openSuccessModal(data, responseData) {
        const kodePermintaan = responseData.kode_permintaan
            || responseData.data?.kode
            || `PR-${new Date().getFullYear()}${String(new Date().getMonth() + 1).padStart(2, '0')}${String(new Date().getDate()).padStart(2, '0')}-${String(Math.floor(Math.random() * 1000)).padStart(3, '0')}`;

        document.getElementById('modal-sukses-kode').textContent = kodePermintaan;
        document.getElementById('modal-sukses-tanggal').textContent = this.formatTanggal(data.tanggal_permintaan);
        document.getElementById('modal-sukses-pemohon').textContent = data.nama_pemohon;
        document.getElementById('modal-sukses-jumlah').textContent = `${data.keranjangBarang.length} jenis barang`;

        this.modalSukses?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    closeSuccessAndRedirect() {
        this.modalSukses?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    openErrorModal(message) {
        const msgEl = document.getElementById('modal-error-pesan');
        if (!this.modalError || !msgEl) {
            document.body.classList.remove('overflow-hidden');
            this.toast.error(message);
            return;
        }

        msgEl.textContent = message;
        this.modalError.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    closeErrorModal() {
        this.modalError?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    formatTanggal(tanggal) {
        return new Date(tanggal).toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
    }
}

class PermintaanApp {
    constructor() {
        this.csrfToken = typeof csrfToken !== 'undefined'
            ? csrfToken
            : (document.querySelector('meta[name="csrf-token"]')?.content || '');

        this.tanggalInput = document.getElementById('tanggal-permintaan');
        this.submitBtn = document.getElementById('submit-permintaan');
        if (this.tanggalInput) {
            this.tanggalInput.valueAsDate = new Date();
        }

        this.toast = new ToastNotifier();
        this.pegawai = new PegawaiSelector(this.csrfToken, () => this.validateSubmitButton());
        this.cart = new PermintaanCart(this.toast, () => this.validateSubmitButton());
        this.catalog = new BarangCatalog(this.csrfToken, this.toast, (barang) => this.cart.selectBarang(barang));
        this.modals = new PermintaanModalFlow(this.csrfToken, this.toast, () => this.resetAfterSubmit());

        this.bindActions();
        this.validateSubmitButton();
    }

    bindActions() {
        document.getElementById('batal-pilih')?.addEventListener('click', () => {
            this.cart.cancelSelection();
            setTimeout(() => this.catalog.showCurrent(), 100);
        });

        document.getElementById('tambah-ke-keranjang')?.addEventListener('click', () => {
            if (this.cart.addSelected(this.pegawai.selectedPegawaiId)) {
                this.catalog.clearSelection();
            }
        });

        this.submitBtn?.addEventListener('click', () => {
            if (!this.pegawai.selectedPegawaiId) {
                this.toast.error('Harap pilih pegawai terlebih dahulu');
                return;
            }

            const tanggalPermintaan = this.tanggalInput?.value || '';
            if (!tanggalPermintaan) {
                this.toast.error('Harap pilih tanggal permintaan terlebih dahulu');
                return;
            }

            if (this.cart.items.length === 0) {
                this.toast.error('Harap tambahkan barang terlebih dahulu');
                return;
            }

            if (this.cart.hasStockOverflow()) {
                this.toast.error('Ada barang yang melebihi stok tersedia. Periksa kembali daftar permintaan.');
                return;
            }

            const summary = this.pegawai.getSummaryInfo();
            this.modals.openSummary({
                tanggal_permintaan: tanggalPermintaan,
                nama_pemohon: summary.namaPemohon,
                nip_pemohon: summary.nipPemohon,
                unit_kerja: summary.unitKerja,
                id_pegawai: summary.idPegawai,
                keranjangBarang: [...this.cart.items],
            }, this.submitBtn);
        });

        window.tutupModalSuksesDanRedirect = () => this.modals.closeSuccessAndRedirect();
        window.tutupModalError = () => this.modals.closeErrorModal();
    }

    validateSubmitButton() {
        if (!this.submitBtn) return;
        this.submitBtn.disabled = !this.pegawai.selectedPegawaiId
            || this.cart.items.length === 0
            || this.cart.hasStockOverflow();
    }

    resetAfterSubmit() {
        if (this.tanggalInput) {
            this.tanggalInput.valueAsDate = new Date();
        }
        this.cart.clear();
        this.catalog.clearSelection();
        this.pegawai.clearSessionSelection();
        this.validateSubmitButton();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new PermintaanApp();
});
