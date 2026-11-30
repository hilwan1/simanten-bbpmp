function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

class VehicleCardRenderer {
    static ICON_MAP = {
        Sedan: 'fa-car',
        'Sepeda Motor': 'fa-motorcycle',
        Minibus: 'fa-bus',
        'Micro Bus': 'fa-bus',
        Pickup: 'fa-truck-pickup',
        'Mobil Work Shop/Services': 'fa-tools',
    };

    getIconHtml(jenis, status) {
        const icon = VehicleCardRenderer.ICON_MAP[jenis] || 'fa-car';
        const colorClass = status === 'tersedia' ? 'text-green-600' : 'text-red-600';
        return `<i class="fas ${icon} text-xl ${colorClass}"></i>`;
    }

    createCard(item) {
        const isAvailable = item.status === 'tersedia';
        const label = document.createElement('label');
        label.className = 'vehicle-card block cursor-pointer kendaraan-item';
        label.setAttribute('data-jenis', item.jenis);
        label.setAttribute('data-id', item.id);

        const badge = isAvailable
            ? `<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                   <i class="fas fa-check-circle mr-1.5"></i> Tersedia
               </span>`
            : `<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                   <i class="fas fa-times-circle mr-1.5"></i> ${escapeHtml(item.status.charAt(0).toUpperCase() + item.status.slice(1))}
               </span>`;

        label.innerHTML = `
            <input type="checkbox"
                   name="kendaraan_id[]"
                   value="${escapeHtml(item.id)}"
                   class="hidden kendaraan-checkbox"
                   data-jenis="${escapeHtml(item.jenis)}"
                   data-nama="${escapeHtml(item.nama_kendaraan)}"
                   data-plat="${escapeHtml(item.plat_nomor)}"
                   data-status="${escapeHtml(item.status)}">
            <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-blue-400 hover:shadow-md transition-all duration-200 h-full flex flex-col">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center"
                         style="background-color: ${isAvailable ? '#d1fae5' : '#fee2e2'}">
                        ${this.getIconHtml(item.jenis, item.status)}
                    </div>
                    ${badge}
                </div>
                <div class="flex-grow">
                    <div class="mb-2">
                        <h4 class="font-bold text-gray-900 text-lg mb-1">${escapeHtml(item.nama_kendaraan)}</h4>
                        <div class="flex items-center text-gray-600 mb-2">
                            <i class="fas fa-tag text-xs mr-2"></i>
                            <span class="text-sm">${escapeHtml(item.jenis)}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-credit-card text-sm mr-2"></i>
                            <span class="font-mono font-medium">${escapeHtml(item.plat_nomor)}</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">
                            <i class="far fa-hand-pointer mr-1"></i>
                            Klik untuk memilih
                        </span>
                        <div class="w-5 h-5 border border-gray-300 rounded flex items-center justify-center checkbox-indicator"></div>
                    </div>
                </div>
            </div>
        `;

        return label;
    }

    renderStateMessage(iconHtml, title, bodyHtml) {
        return `
            <div class="col-span-full text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    ${iconHtml}
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">${escapeHtml(title)}</h3>
                ${bodyHtml}
            </div>
        `;
    }
}

class VehicleFilter {
    static LABELS = {
        all: 'Semua kendaraan',
        Sedan: 'Kendaraan sedan',
        'Sepeda Motor': 'Sepeda motor',
        Minibus: 'Kendaraan minibus',
        'Micro Bus': 'Micro bus',
        Pickup: 'Pickup/truk',
        'Mobil Work Shop/Services': 'Kendaraan workshop',
    };

    constructor(containerEl, filterContainerEl, filterInfoEl, activeFilterTextEl) {
        this.containerEl = containerEl;
        this.filterContainerEl = filterContainerEl;
        this.filterInfoEl = filterInfoEl;
        this.activeFilterTextEl = activeFilterTextEl;

        this.bindEvents();
    }

    bindEvents() {
        this.filterContainerEl?.addEventListener('click', (e) => {
            const button = e.target.closest('.filter-jenis');
            if (!button) return;
            this.applyFilter(button.getAttribute('data-jenis') || 'all');
        });
    }

    setActiveButton(jenis) {
        const buttons = this.filterContainerEl?.querySelectorAll('.filter-jenis') || [];
        buttons.forEach((btn) => {
            const isActive = btn.getAttribute('data-jenis') === jenis;
            btn.classList.toggle('bg-blue-500', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('bg-gray-100', !isActive);
            btn.classList.toggle('text-gray-700', !isActive);
            btn.classList.remove('hover:bg-blue-100', 'hover:text-blue-700');
            if (!isActive) {
                btn.classList.add('hover:bg-blue-100', 'hover:text-blue-700');
            }
            btn.querySelector('i')?.classList.toggle('text-white', isActive);
        });
    }

    applyFilter(jenis) {
        this.setActiveButton(jenis);

        const items = this.containerEl?.querySelectorAll('.kendaraan-item') || [];
        let visibleCount = 0;

        items.forEach((item) => {
            if (jenis === 'all' || item.getAttribute('data-jenis') === jenis) {
                item.style.display = 'block';
                visibleCount++;
                item.style.opacity = '0';
                item.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, 50);
            } else {
                item.style.display = 'none';
            }
        });

        const filterText = VehicleFilter.LABELS[jenis] || jenis;
        if (this.filterInfoEl && this.activeFilterTextEl) {
            this.filterInfoEl.classList.remove('hidden');
            this.activeFilterTextEl.textContent = filterText;
        }

        const existingMsg = this.containerEl?.querySelector('.no-results-message');
        existingMsg?.remove();

        if (visibleCount === 0 && jenis !== 'all' && this.containerEl) {
            const noResults = document.createElement('div');
            noResults.className = 'col-span-full text-center py-12 no-results-message';
            noResults.innerHTML = `
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Kendaraan ${escapeHtml(filterText)} yang Tersedia</h3>
                <p class="text-gray-500">Silakan pilih jenis kendaraan lain.</p>
            `;
            this.containerEl.appendChild(noResults);
        }
    }
}

class PeminjamanKendaraanForm {
    constructor(formEl) {
        this.form = formEl;
        this.availableUrl = formEl.dataset.availableUrl || '';
        this.pegawaiUrl = formEl.dataset.pegawaiUrl || '';
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        this.tanggalMulai = formEl.querySelector('input[name="tanggal_mulai"]');
        this.tanggalSelesai = formEl.querySelector('input[name="tanggal_selesai"]');
        this.unitKerjaSelect = document.getElementById('unit_kerja');
        this.namaPegawaiSelect = document.getElementById('nama_pegawai');
        this.containerKendaraan = document.getElementById('container-kendaraan');
        this.filterInfo = document.getElementById('filter-info');
        this.activeFilterText = document.getElementById('active-filter');
        this.selectedCounter = document.getElementById('selected-counter');
        this.selectedCountText = document.getElementById('selected-count');
        this.selectedSummary = document.getElementById('selected-vehicles-summary');
        this.selectedList = document.getElementById('selected-vehicles-list');

        this.renderer = new VehicleCardRenderer();
        this.filter = new VehicleFilter(
            this.containerKendaraan,
            document.getElementById('filter-container'),
            this.filterInfo,
            this.activeFilterText
        );
        this.dateChangeTimeout = null;

        this.init();
    }

    init() {
        this.setupDateListeners();
        this.setupUnitKerjaListener();
        this.setupVehicleSelectionListeners();
        this.setupFormSubmit();
    }

    setupDateListeners() {
        if (!this.tanggalMulai || !this.tanggalSelesai) return;

        const today = new Date().toISOString().split('T')[0];
        this.tanggalMulai.min = today;
        this.tanggalSelesai.min = today;

        this.tanggalMulai.addEventListener('change', () => {
            if (this.tanggalSelesai.value && this.tanggalMulai.value > this.tanggalSelesai.value) {
                this.tanggalSelesai.value = this.tanggalMulai.value;
            }
            this.tanggalSelesai.min = this.tanggalMulai.value;

            if (this.tanggalMulai.value && this.tanggalSelesai.value) {
                this.scheduleVehicleLoad(this.tanggalMulai.value, this.tanggalSelesai.value);
            }
        });

        this.tanggalSelesai.addEventListener('change', () => {
            if (this.tanggalMulai.value && this.tanggalSelesai.value) {
                this.scheduleVehicleLoad(this.tanggalMulai.value, this.tanggalSelesai.value);
            }
        });
    }

    scheduleVehicleLoad(startDate, endDate) {
        clearTimeout(this.dateChangeTimeout);
        this.dateChangeTimeout = setTimeout(() => this.loadVehiclesByDate(startDate, endDate), 500);
    }

    async loadVehiclesByDate(startDate, endDate) {
        if (!startDate || !endDate || !this.containerKendaraan) return;

        this.containerKendaraan.innerHTML = this.renderer.renderStateMessage(
            '<i class="fas fa-spinner fa-spin text-blue-500 text-2xl"></i>',
            'Memuat kendaraan tersedia...',
            `<p class="text-gray-500">Mencari kendaraan yang tersedia pada ${escapeHtml(startDate)} hingga ${escapeHtml(endDate)}</p>`
        );

        if (this.filterInfo && this.activeFilterText) {
            this.filterInfo.classList.remove('hidden');
            this.activeFilterText.textContent = `Kendaraan tersedia pada ${startDate} hingga ${endDate}`;
        }

        this.filter.setActiveButton('all');
        this.updateSelectedVehicles();

        try {
            const response = await fetch(this.availableUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
                body: JSON.stringify({
                    tanggal_mulai: startDate,
                    tanggal_selesai: endDate,
                }),
            });

            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const data = await response.json();

            if (data.success && data.kendaraan && data.kendaraan.length > 0) {
                this.containerKendaraan.innerHTML = '';
                data.kendaraan.forEach((item) => {
                    this.containerKendaraan.appendChild(this.renderer.createCard(item));
                });
            } else {
                this.containerKendaraan.innerHTML = this.renderer.renderStateMessage(
                    '<i class="fas fa-car text-gray-400 text-2xl"></i>',
                    'Tidak Ada Kendaraan Tersedia',
                    `<p class="text-gray-500 mb-4">Tidak ada kendaraan yang tersedia pada periode tanggal yang dipilih (${escapeHtml(startDate)} - ${escapeHtml(endDate)}).</p>
                     <div class="text-sm text-gray-600">
                         <p><i class="fas fa-info-circle mr-2"></i>Kendaraan mungkin sedang dipinjam atau dalam perawatan.</p>
                         <p class="mt-1"><i class="fas fa-lightbulb mr-2"></i>Coba pilih periode tanggal yang berbeda.</p>
                     </div>`
                );
            }
        } catch (error) {
            this.containerKendaraan.innerHTML = this.renderer.renderStateMessage(
                '<i class="fas fa-exclamation-triangle text-yellow-500 text-2xl"></i>',
                'Gagal Memuat Kendaraan',
                '<p class="text-gray-500">Terjadi kesalahan saat memuat data kendaraan. Silakan refresh halaman.</p>'
            );
        }
    }

    setupVehicleSelectionListeners() {
        this.containerKendaraan?.addEventListener('change', (e) => {
            const checkbox = e.target.closest('.kendaraan-checkbox');
            if (!checkbox) return;
            this.handleVehicleSelection(checkbox);
        });

        this.selectedList?.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.remove-vehicle');
            if (!removeBtn) return;
            const vehicleId = removeBtn.getAttribute('data-id');
            const checkbox = this.containerKendaraan?.querySelector(`.kendaraan-checkbox[value="${CSS.escape(vehicleId)}"]`);
            if (checkbox) {
                checkbox.checked = false;
                this.handleVehicleSelection(checkbox);
            }
        });
    }

    handleVehicleSelection(checkbox) {
        const card = checkbox.closest('.vehicle-card');
        const indicator = card?.querySelector('.checkbox-indicator');
        const cardInner = card?.querySelector('div');

        if (checkbox.checked) {
            cardInner?.classList.add('selected-vehicle');
            if (indicator) {
                indicator.innerHTML = '<i class="fas fa-check text-white text-xs"></i>';
                indicator.classList.remove('border-gray-300');
                indicator.classList.add('bg-blue-500', 'border-blue-500');
            }
        } else {
            cardInner?.classList.remove('selected-vehicle');
            if (indicator) {
                indicator.innerHTML = '';
                indicator.classList.remove('bg-blue-500', 'border-blue-500');
                indicator.classList.add('border-gray-300');
            }
        }

        this.updateSelectedVehicles();
    }

    updateSelectedVehicles() {
        const checkboxes = this.containerKendaraan?.querySelectorAll('.kendaraan-checkbox:checked') || [];
        if (this.selectedCountText) {
            this.selectedCountText.textContent = checkboxes.length;
        }

        const hasSelection = checkboxes.length > 0;
        this.selectedCounter?.classList.toggle('hidden', !hasSelection);
        this.selectedSummary?.classList.toggle('hidden', !hasSelection);

        if (!hasSelection || !this.selectedList) return;

        this.selectedList.innerHTML = '';
        checkboxes.forEach((checkbox, index) => {
            const item = document.createElement('div');
            item.className = 'flex items-center justify-between text-sm bg-white p-2 rounded';
            item.innerHTML = `
                <div>
                    <span class="font-medium">${index + 1}. ${escapeHtml(checkbox.getAttribute('data-nama'))}</span>
                    <div class="flex items-center text-gray-600 text-xs mt-1">
                        <span class="bg-gray-100 px-2 py-1 rounded mr-2">${escapeHtml(checkbox.getAttribute('data-jenis'))}</span>
                        <span class="font-mono">${escapeHtml(checkbox.getAttribute('data-plat'))}</span>
                    </div>
                </div>
                <button type="button" class="text-red-500 hover:text-red-700 remove-vehicle" data-id="${escapeHtml(checkbox.value)}" aria-label="Hapus pilihan">
                    <i class="fas fa-times"></i>
                </button>
            `;
            this.selectedList.appendChild(item);
        });
    }

    setupUnitKerjaListener() {
        if (!this.unitKerjaSelect || !this.namaPegawaiSelect) return;

        this.unitKerjaSelect.addEventListener('change', async () => {
            const timkerId = this.unitKerjaSelect.value;
            if (!timkerId) {
                this.namaPegawaiSelect.disabled = true;
                this.namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500">Pilih Unit Kerja terlebih dahulu</option>';
                return;
            }

            this.namaPegawaiSelect.disabled = false;
            this.namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500">Memuat data pegawai...</option>';

            try {
                const response = await fetch(`${this.pegawaiUrl}?id_timker=${encodeURIComponent(timkerId)}`);
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                const data = await response.json();

                if (data.length > 0) {
                    this.namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500">Pilih Pegawai</option>';
                    data.forEach((pegawai) => {
                        const option = document.createElement('option');
                        option.value = pegawai.id_pegawai;
                        option.textContent = `${pegawai.nama_lengkap} - ${pegawai.nip}`;
                        option.className = 'text-gray-900';
                        this.namaPegawaiSelect.appendChild(option);
                    });
                } else {
                    this.namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500">Tidak ada pegawai di unit ini</option>';
                }
            } catch (error) {
                this.namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500">Gagal memuat data. Coba lagi.</option>';
            }
        });
    }

    setupFormSubmit() {
        this.form.addEventListener('submit', (e) => {
            const checks = [
                {
                    valid: this.form.querySelectorAll('input[name="kendaraan_id[]"]:checked').length > 0,
                    message: 'Silakan pilih minimal 1 kendaraan',
                },
                {
                    valid: Boolean(this.namaPegawaiSelect?.value),
                    message: 'Silakan pilih pegawai terlebih dahulu',
                },
                {
                    valid: Boolean(this.unitKerjaSelect?.value),
                    message: 'Silakan pilih unit kerja terlebih dahulu',
                },
                {
                    valid: Boolean(this.tanggalMulai?.value && this.tanggalSelesai?.value),
                    message: 'Silakan isi tanggal mulai dan selesai',
                },
                {
                    valid: Boolean(this.form.querySelector('textarea[name="keperluan"]')?.value.trim()),
                    message: 'Silakan isi keperluan peminjaman',
                },
            ];

            const failed = checks.find((check) => !check.valid);
            if (failed) {
                e.preventDefault();
                alert(failed.message);
                return false;
            }

            const submitBtn = this.form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim...';
            }

            return true;
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formPeminjaman');
    if (form) {
        new PeminjamanKendaraanForm(form);
    }
});
