class AdminLayoutController {
    constructor() {
        this.sidebarOpen = window.innerWidth > 1024;
        this.activeMenu = 'dashboard';
        this.currentPath = window.location.pathname;
        this.openPermintaan = false;
        this.openPeminjaman = false;
        this.touchStartX = 0;
        this.touchEndX = 0;
    }

    toAlpineData() {
        return {
            sidebarOpen: this.sidebarOpen,
            activeMenu: this.activeMenu,
            currentPath: this.currentPath,
            openPermintaan: this.openPermintaan,
            openPeminjaman: this.openPeminjaman,
            touchStartX: this.touchStartX,
            touchEndX: this.touchEndX,

            init() {
                const path = window.location.pathname;
                this.currentPath = path;
                this.openPermintaan = false;
                this.openPeminjaman = false;

                // Match specific routes before general prefixes (e.g. rekap-peminjaman before peminjaman).
                if (path.includes('/admin/dashboard')) {
                    this.activeMenu = 'dashboard';
                } else if (path.includes('/admin/barang')) {
                    this.activeMenu = 'data-barang';
                } else if (path.includes('/admin/kendaraan')) {
                    this.activeMenu = 'data-kendaraan';
                } else if (path.includes('/admin/rekap-peminjaman')) {
                    this.activeMenu = 'peminjaman';
                    this.openPeminjaman = true;
                } else if (path.includes('/admin/riwayat') || path.includes('/admin/rekap')) {
                    this.activeMenu = 'permintaan';
                    this.openPermintaan = true;
                } else if (path.includes('/admin/permintaan')) {
                    this.activeMenu = 'permintaan';
                    this.openPermintaan = true;
                } else if (path.includes('/admin/peminjaman')) {
                    this.activeMenu = 'peminjaman';
                    this.openPeminjaman = true;
                } else if (path.includes('/admin/pegawai')) {
                    this.activeMenu = 'pegawai';
                } else if (path.includes('/admin/akun')) {
                    this.activeMenu = 'akun';
                }

                this.setupSwipeDetection();
            },

            setupSwipeDetection() {
                const mainContent = document.querySelector('.main-content');
                if (!mainContent) return;

                mainContent.addEventListener('touchstart', (e) => {
                    this.touchStartX = e.changedTouches[0].screenX;
                }, { passive: true });

                mainContent.addEventListener('touchend', (e) => {
                    this.touchEndX = e.changedTouches[0].screenX;
                    this.handleSwipe();
                }, { passive: true });
            },

            handleSwipe() {
                if (window.innerWidth >= 1024) return;

                const swipeThreshold = 50;
                const swipeDistance = this.touchEndX - this.touchStartX;

                if (swipeDistance > swipeThreshold && !this.sidebarOpen) {
                    this.sidebarOpen = true;
                } else if (swipeDistance < -swipeThreshold && this.sidebarOpen) {
                    this.sidebarOpen = false;
                }
            },

            closeSidebarMobile() {
                if (window.innerWidth < 1024) {
                    this.sidebarOpen = false;
                }
            }
        };
    }
}

class KategoriModalManager {
    constructor() {
        this.modal = document.getElementById('modalKategori');
        this.input = document.getElementById('namaKategori');
        this.error = document.getElementById('errorKategori');
        this.select = document.getElementById('selectKategori');
        this.storeUrl = this.modal?.dataset.storeUrl || '';
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        if (this.modal) {
            this.bindEvents();
        }
    }

    bindEvents() {
        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) {
                this.close();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !this.modal.classList.contains('hidden')) {
                this.close();
            }
        });
    }

    open() {
        if (!this.modal) return;
        this.modal.classList.remove('hidden');
        if (this.error) {
            this.error.classList.add('hidden');
            this.error.innerText = '';
        }
        if (this.input) {
            this.input.focus();
        }
    }

    close() {
        if (!this.modal) return;
        this.modal.classList.add('hidden');
    }

    async save() {
        const namaKategori = this.input?.value.trim() || '';
        if (!namaKategori || !this.storeUrl) {
            this.showError('Nama kategori wajib diisi.');
            return;
        }

        try {
            const response = await fetch(this.storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ nama_kategori: namaKategori })
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const res = await response.json();
            if (this.select) {
                const option = document.createElement('option');
                option.value = res.id_kategori;
                option.textContent = res.nama_kategori;
                option.selected = true;
                this.select.appendChild(option);
            }

            if (this.input) this.input.value = '';
            this.close();
        } catch (err) {
            this.showError('Gagal menambahkan kategori.');
        }
    }

    showError(message) {
        if (!this.error) return;
        this.error.classList.remove('hidden');
        this.error.innerText = message;
    }
}

window.createAdminLayoutState = function () {
    return new AdminLayoutController().toAlpineData();
};

document.addEventListener('DOMContentLoaded', () => {
    const kategoriModal = new KategoriModalManager();
    window.openKategoriModal = () => kategoriModal.open();
    window.closeKategoriModal = () => kategoriModal.close();
    window.simpanKategori = () => kategoriModal.save();
});
