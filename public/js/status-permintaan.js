document.addEventListener('DOMContentLoaded', function() {
    let currentPage = 1;
    let totalPages = 1;
    let totalItems = 0;
    let perPage = 10;
    let filterStatus = '';
    let filterTanggalDari = '';
    let filterTanggalSampai = '';

    // Deklarasikan fungsi secara global
    window.bukaModalDetail = async function(kodePermintaan, idPermintaan) {
        const modal = document.getElementById('modal-detail-permintaan');
        const tbody = document.getElementById('modal-daftar-barang');
        
        // Tampilkan modal dengan loading state
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Tampilkan loading di tabel
        tbody.innerHTML = `
            <tr id="modal-loading">
                <td colspan="5" class="px-4 py-8 text-center">
                    <div class="flex justify-center items-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                        <span class="ml-3 text-gray-500">Memuat data...</span>
                    </div>
                </td>
            </tr>
        `;
        
        try {
            // Ambil data detail permintaan dari API
            const response = await fetch(`/permintaan/get-detail/${idPermintaan}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const result = await response.json();
            
            if (result.success && result.data) {
                const data = result.data;
                
                // Update informasi utama
                document.getElementById('modal-kode-permintaan').textContent = kodePermintaan;
                document.getElementById('modal-tanggal-permintaan').textContent = data.tanggal_formatted;
                document.getElementById('modal-jumlah-barang').textContent = `${data.detail_permintaan.length} barang`;
                
                // Update status dengan warna yang sesuai
                const statusElement = document.getElementById('modal-status-permintaan');
                statusElement.textContent = data.status.toUpperCase();
                
                // Set warna status
                const statusColors = {
                    'diproses': 'bg-blue-100 text-blue-800',
                    'diterima': 'bg-green-100 text-green-800',
                    'ditolak': 'bg-red-100 text-red-800'
                };
                statusElement.className = `px-3 py-1 rounded-full text-xs font-medium ${statusColors[data.status] || 'bg-gray-100 text-gray-800'}`;
                
                // Update informasi pemohon
                document.getElementById('modal-nama-pemohon').textContent = data.nama_pemohon;
                document.getElementById('modal-unit-kerja').textContent = data.unit_kerja;
                
                // Update daftar barang
                let barangHtml = '';
                if (data.detail_permintaan && data.detail_permintaan.length > 0) {
                    data.detail_permintaan.forEach((detail, index) => {
                        barangHtml += `
                            <tr class="${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} border-b border-gray-200">
                                <td class="px-4 py-3 text-sm text-gray-700">${index + 1}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">${detail.kode_barang}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">${detail.barang?.nama_barang || 'Tidak diketahui'}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">${detail.jumlah}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">${detail.barang?.satuan || '-'}</td>
                            </tr>
                        `;
                    });
                } else {
                    barangHtml = `
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-box-open text-2xl mb-2 text-gray-300"></i>
                                <p>Tidak ada data barang</p>
                            </td>
                        </tr>
                    `;
                }
                
                tbody.innerHTML = barangHtml;
            } else {
                // Jika gagal mengambil data
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-red-500">
                            <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                            <p>Gagal memuat detail permintaan</p>
                            <p class="text-sm mt-1">${result.message || 'Terjadi kesalahan'}</p>
                        </td>
                    </tr>
                `;
            }
        } catch (error) {
            console.error('Error loading detail:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-red-500">
                        <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                        <p>Gagal memuat detail permintaan</p>
                        <p class="text-sm mt-1">${error.message || 'Koneksi terputus'}</p>
                    </td>
                </tr>
            `;
        }
    };
    
    window.tutupModalDetail = function() {
        const modal = document.getElementById('modal-detail-permintaan');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    };

    // Load data pertama kali
    loadData();

    // Event listener untuk filter
    document.getElementById('filter-status').addEventListener('change', function() {
        filterStatus = this.value;
        // Jika memilih status selain 'diproses', kembalikan ke 'diproses'
        if (filterStatus !== 'diproses' && filterStatus !== '') {
            alert('Hanya status "Diproses" yang ditampilkan di halaman ini.');
            this.value = 'diproses';
            filterStatus = 'diproses';
        }
    });

    document.getElementById('filter-tanggal-dari').addEventListener('change', function() {
        filterTanggalDari = this.value;
    });

    document.getElementById('filter-tanggal-sampai').addEventListener('change', function() {
        filterTanggalSampai = this.value;
    });

    // Tombol apply filter
    document.getElementById('btn-apply-filter').addEventListener('click', function() {
        currentPage = 1;
        loadData();
    });

    // Tombol reset filter
    document.getElementById('btn-reset-filter').addEventListener('click', function() {
        document.getElementById('filter-status').value = '';
        document.getElementById('filter-tanggal-dari').value = '';
        document.getElementById('filter-tanggal-sampai').value = '';
        
        filterStatus = '';
        filterTanggalDari = '';
        filterTanggalSampai = '';
        currentPage = 1;
        
        loadData();
    });

    // Tombol refresh
    document.getElementById('btn-refresh').addEventListener('click', function() {
        loadData();
    });

    // Pagination previous
    document.getElementById('btn-prev').addEventListener('click', function() {
        if (currentPage > 1) {
            currentPage--;
            loadData();
        }
    });

    // Pagination next
    document.getElementById('btn-next').addEventListener('click', function() {
        if (currentPage < totalPages) {
            currentPage++;
            loadData();
        }
    });

    // Fungsi untuk memuat data
    async function loadData() {
        const tableBody = document.getElementById('status-table-body');
        const loadingRow = document.getElementById('loading-row');
        
        // Tampilkan loading
        if (!loadingRow) {
            tableBody.innerHTML = `
                <tr id="loading-row">
                    <td colspan="7" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
                            <p class="text-gray-500">Memuat data permintaan...</p>
                        </div>
                    </td>
                </tr>
            `;
        }

        try {
            // Build query parameters
            const params = new URLSearchParams({
                page: currentPage,
                filter_status: filterStatus,
                filter_tanggal_dari: filterTanggalDari,
                filter_tanggal_sampai: filterTanggalSampai,
                ajax: 1
            });

            const response = await fetch(`/permintaan/status?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data.success) {
                // Update pagination info
                totalPages = data.last_page;
                totalItems = data.total;
                perPage = data.per_page;
                
                // Update UI
                updatePaginationInfo(data);
                updateTableData(data.data);
                updateStatistics(data.statistics); // Gunakan statistics dari backend
            }
        } catch (error) {
            console.error('Error loading data:', error);
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-red-500">
                        <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                        <p>Gagal memuat data. Silakan coba lagi.</p>
                    </td>
                </tr>
            `;
        }
    }

    // Fungsi untuk mengupdate tabel dengan data baru
    function updateTableData(items) {
        const tableBody = document.getElementById('status-table-body');
        
        if (items.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                        <p>Tidak ada permintaan yang sedang diproses</p>
                        <p class="text-sm mt-2">Semua permintaan Anda sudah diproses. Cek <a href="/permintaan/riwayat" class="text-blue-600 hover:underline">Riwayat Permintaan</a></p>
                    </td>
                </tr>
            `;
            return;
        }

        let html = '';
        
        items.forEach(item => {
            // Generate kode referensi
            const date = new Date(item.tanggal);
            const kodeReferensi = `PR-${date.getFullYear()}${String(date.getMonth() + 1).padStart(2, '0')}-${String(item.kode_permintaan).padStart(4, '0')}`;
            
            // Status colors (hanya diproses)
            const statusColors = {
                'diproses': 'bg-blue-100 text-blue-800'
            };
            const statusColor = statusColors[item.status] || 'bg-gray-100 text-gray-800';

            html += `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-700">
                        ${kodeReferensi}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        ${new Date(item.tanggal).toLocaleDateString('id-ID')}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        ${item.user?.nama_lengkap || 'Tidak diketahui'}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        ${item.user?.unit_kerja || 'Tidak diketahui'}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        ${item.detail_permintaan_user?.length || 0} barang
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-medium ${statusColor}">
                            ${item.status.toUpperCase()}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <button type="button" 
                                class="text-blue-600 hover:text-blue-800 mr-3 btn-detail-permintaan"
                                data-kode="${kodeReferensi}"
                                data-id="${item.kode_permintaan}">
                            <i class="fas fa-eye"></i> Detail
                        </button>
                    </td>
                </tr>
            `;
        });

        tableBody.innerHTML = html;

        // Re-attach event listeners untuk tombol detail
        document.querySelectorAll('.btn-detail-permintaan').forEach(button => {
            button.addEventListener('click', function() {
                const kodePermintaan = this.getAttribute('data-kode');
                const idPermintaan = this.getAttribute('data-id');
                bukaModalDetail(kodePermintaan, idPermintaan);
            });
        });
    }

    // Fungsi untuk mengupdate informasi pagination
    function updatePaginationInfo(data) {
        document.getElementById('pagination-start').textContent = data.from || 0;
        document.getElementById('pagination-end').textContent = data.to || 0;
        document.getElementById('pagination-total').textContent = data.total || 0;
        document.getElementById('total-data').textContent = `${data.total || 0} permintaan sedang diproses`;

        // Update tombol pagination
        document.getElementById('btn-prev').disabled = currentPage === 1;
        document.getElementById('btn-next').disabled = currentPage === totalPages;

        // Update nomor halaman
        const paginationNumbers = document.getElementById('pagination-numbers');
        paginationNumbers.innerHTML = '';

        const maxVisiblePages = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

        if (endPage - startPage + 1 < maxVisiblePages) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }

        for (let i = startPage; i <= endPage; i++) {
            const button = document.createElement('button');
            button.className = `px-3 py-1 border rounded-md ${i === currentPage ? 'bg-blue-600 text-white border-blue-600' : 'border-gray-300 text-gray-700 hover:bg-gray-50'}`;
            button.textContent = i;
            button.addEventListener('click', () => {
                currentPage = i;
                loadData();
            });
            paginationNumbers.appendChild(button);
        }
    }

    // Fungsi untuk mengupdate statistik dari data backend
    function updateStatistics(stats) {
        // Update statistik diproses
        document.getElementById('stat-diproses').textContent = stats.diproses || 0;
        
        // Update statistik diterima dan ditolak (hanya untuk informasi)
        document.getElementById('stat-diterima').textContent = stats.diterima || 0;
        document.getElementById('stat-ditolak').textContent = stats.ditolak || 0;
    }
    
    // Event listener untuk modal backdrop
    document.addEventListener('click', function(event) {
        const modal = document.getElementById('modal-detail-permintaan');
        if (event.target === modal) {
            tutupModalDetail();
        }
    });
    
    // Event listener untuk escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalDetail();
        }
    });
});