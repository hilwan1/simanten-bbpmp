let currentPage = 1;
let totalPages = 1;
let totalItems = 0;
let perPage = 10;
let filterStatus = '';
let filterTanggalDari = '';
let filterTanggalSampai = '';

// Fungsi untuk format tanggal
function formatTanggal(tanggal) {
    const date = new Date(tanggal);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
}

// Fungsi untuk mendapatkan warna status
function getStatusColor(status) {
    const colors = {
        'diterima': 'bg-green-100 text-green-800',
        'ditolak': 'bg-red-100 text-red-800',
        'diinput': 'bg-green-100 text-green-800'
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
}

// Fungsi untuk mendapatkan teks status
function getStatusText(status) {
    const texts = {
        'diterima': 'DITERIMA',
        'ditolak': 'DITOLAK',
        'diinput': 'DITERIMA'
    };
    return texts[status] || status.toUpperCase();
}

// Fungsi untuk memuat data dari API
async function loadData() {
    const tableBody = document.getElementById('riwayat-table-body');
    
    // Tampilkan loading
    tableBody.innerHTML = `
        <tr id="loading-row">
            <td colspan="7" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center justify-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
                    <p class="text-gray-500">Memuat data riwayat...</p>
                </div>
            </td>
        </tr>
    `;

    try {
        // Build query parameters
        const params = new URLSearchParams({
            page: currentPage,
            filter_status: filterStatus,
            filter_tanggal_dari: filterTanggalDari,
            filter_tanggal_sampai: filterTanggalSampai,
            ajax: 1
        });

        const response = await fetch(`/permintaan/riwayat?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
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
            updateStatistics(data.statistics);
        } else {
            throw new Error(data.message || 'Gagal memuat data');
        }
    } catch (error) {
        console.error('Error loading data:', error);
        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-red-500">
                    <i class="fas fa-exclamation-triangle text-4xl mb-4"></i>
                    <p class="text-lg mb-2">Gagal memuat data</p>
                    <p class="text-sm">${error.message}</p>
                    <button onclick="loadData()" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="fas fa-redo mr-2"></i> Coba Lagi
                    </button>
                </td>
            </tr>
        `;
    }
}

// Fungsi untuk mengupdate tabel dengan data baru
function updateTableData(items) {
    const tableBody = document.getElementById('riwayat-table-body');
    
    if (items.length === 0) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                    <p class="text-lg mb-2">Tidak ada data riwayat ditemukan</p>
                    <p class="text-sm">Belum ada permintaan yang telah diproses (diterima/ditolak)</p>
                </td>
            </tr>
        `;
        return;
    }

    let html = '';
    
    items.forEach(item => {
        html += `
            <tr class="border-b border-gray-200 hover:bg-gray-50 transition duration-150">
                <td class="px-6 py-4">
                    <div class="text-sm font-medium text-gray-900">${item.kode_referensi}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm text-gray-700">${formatTanggal(item.tanggal)}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm text-gray-700">${item.jumlah_barang} jenis</div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm text-gray-700">${item.total_item} item</div>
                </td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-medium ${getStatusColor(item.status)}">
                        ${getStatusText(item.status)}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm text-gray-700 max-w-xs truncate" title="${item.keterangan}">
                        ${item.keterangan}
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="text-blue-600 hover:text-blue-800 btn-detail-riwayat"
                                data-id="${item.id}">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button type="button" 
                                class="text-green-600 hover:text-green-800 btn-print-riwayat"
                                data-id="${item.id}">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });

    tableBody.innerHTML = html;
    
    // Tambahkan event listener ke tombol detail
    document.querySelectorAll('.btn-detail-riwayat').forEach(button => {
        button.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-id'));
            bukaModalDetail(id);
        });
    });
    
    // Tambahkan event listener ke tombol print
    document.querySelectorAll('.btn-print-riwayat').forEach(button => {
        button.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-id'));
            printPermintaan(id);
        });
    });
}

// Fungsi untuk mengupdate informasi pagination
function updatePaginationInfo(data) {
    document.getElementById('pagination-start').textContent = data.from || 0;
    document.getElementById('pagination-end').textContent = data.to || 0;
    document.getElementById('pagination-total').textContent = data.total || 0;
    document.getElementById('total-data').textContent = `${data.total || 0} data ditemukan`;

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

// Fungsi untuk mengupdate statistik
function updateStatistics(stats) {
    // Update untuk backend menggunakan 'diterima' dan 'ditolak'
    document.getElementById('stat-approved').textContent = stats.diterima || 0;
    document.getElementById('stat-rejected').textContent = stats.ditolak || 0;
}

// Fungsi untuk membuka modal detail dengan data dari API
async function bukaModalDetail(idPermintaan) {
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
        // Ambil data detail permintaan dari API (gunakan API yang sama dengan status)
        const response = await fetch(`/permintaan/get-detail/${idPermintaan}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const result = await response.json();
        
        if (result.success && result.data) {
            const data = result.data;
            
            // Update informasi utama
            document.getElementById('modal-kode-permintaan').textContent = data.kode_referensi;
            document.getElementById('modal-tanggal-permintaan').textContent = data.tanggal_formatted;
            document.getElementById('modal-jumlah-barang').textContent = `${data.detail_permintaan.length} jenis`;
            
            // Update status dengan warna yang sesuai
            const statusElement = document.getElementById('modal-status-permintaan');
            statusElement.textContent = getStatusText(data.status);
            
            // Set warna status
            const statusColors = {
                'diterima': 'bg-green-100 text-green-800',
                'ditolak': 'bg-red-100 text-red-800'
            };
            statusElement.className = `px-3 py-1 rounded-full text-xs font-medium ${statusColors[data.status] || 'bg-gray-100 text-gray-800'}`;
            
            // Update informasi pemohon
            document.getElementById('modal-nama-pemohon').textContent = data.nama_pemohon;
            document.getElementById('modal-unit-kerja').textContent = data.unit_kerja;
            document.getElementById('modal-nip').textContent = '-'; // Tambahkan field NIP jika ada di User model
            document.getElementById('modal-email').textContent = '-'; // Tambahkan field email jika ada di User model
            
            // Update daftar barang
            let barangHtml = '';
            if (data.detail_permintaan && data.detail_permintaan.length > 0) {
                // Hitung total item
                const totalItem = data.detail_permintaan.reduce((sum, item) => sum + item.jumlah, 0);
                document.getElementById('modal-jumlah-barang').textContent = `${data.detail_permintaan.length} jenis (${totalItem} item)`;
                
                data.detail_permintaan.forEach((detail, index) => {
                    barangHtml += `
                        <tr class="${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} border-b border-gray-200">
                            <td class="px-4 py-3 text-sm text-center text-gray-700">${index + 1}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">${detail.kode_barang}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">${detail.barang?.nama_barang || 'Tidak diketahui'}</td>
                            <td class="px-4 py-3 text-sm text-center text-gray-700">${detail.jumlah}</td>
                            <td class="px-4 py-3 text-sm text-center text-gray-700">${detail.barang?.satuan || '-'}</td>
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
}

// Fungsi untuk menutup modal detail
window.tutupModalDetail = function() {
    const modal = document.getElementById('modal-detail-permintaan');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
};

// Fungsi untuk print permintaan
async function printPermintaan(id) {
    try {
        // Ambil data detail dari API
        const response = await fetch(`/permintaan/get-detail/${id}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const result = await response.json();
        
        if (result.success && result.data) {
            const item = result.data;
            
            // Hitung total item
            const totalItem = item.detail_permintaan.reduce((sum, detail) => sum + detail.jumlah, 0);
            
            // Buat window print
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Cetak Permintaan ${item.kode_referensi}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
                        .header h1 { color: #333; margin: 0; }
                        .info { margin-bottom: 20px; }
                        .info table { width: 100%; border-collapse: collapse; }
                        .info td { padding: 8px; border: 1px solid #ddd; }
                        .info td:first-child { font-weight: bold; width: 200px; background-color: #f5f5f5; }
                        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        .table th { background-color: #f5f5f5; padding: 10px; border: 1px solid #ddd; text-align: left; font-weight: bold; }
                        .table td { padding: 10px; border: 1px solid #ddd; }
                        .status { padding: 5px 10px; border-radius: 3px; font-weight: bold; display: inline-block; }
                        .diterima { background-color: #d4edda; color: #155724; }
                        .ditolak { background-color: #f8d7da; color: #721c24; }
                        .footer { margin-top: 50px; }
                        .signature { width: 100%; border-top: 1px solid #333; padding-top: 20px; }
                        .signature td { width: 50%; vertical-align: top; }
                        @media print {
                            body { margin: 0; }
                            .no-print { display: none; }
                            .header { margin-top: 0; }
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>DETAIL PERMINTAAN BARANG</h1>
                        <p>${item.kode_referensi}</p>
                    </div>
                    
                    <div class="info">
                        <table>
                            <tr>
                                <td>Kode Permintaan</td>
                                <td>${item.kode_referensi}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Permintaan</td>
                                <td>${item.tanggal_formatted}</td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td>
                                    <span class="status ${item.status === 'diterima' ? 'diterima' : 'ditolak'}">
                                        ${item.status === 'diterima' ? 'DITERIMA' : 'DITOLAK'}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Nama Pemohon</td>
                                <td>${item.nama_pemohon}</td>
                            </tr>
                            <tr>
                                <td>Unit Kerja</td>
                                <td>${item.unit_kerja}</td>
                            </tr>
                            <tr>
                                <td>Jumlah Barang</td>
                                <td>${item.detail_permintaan.length} jenis (${totalItem} item)</td>
                            </tr>
                        </table>
                    </div>
                    
                    <h3>Daftar Barang</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${item.detail_permintaan.map((detail, index) => `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${detail.kode_barang}</td>
                                    <td>${detail.barang?.nama_barang || 'Tidak diketahui'}</td>
                                    <td>${detail.jumlah}</td>
                                    <td>${detail.barang?.satuan || '-'}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                    
                    <div class="footer">
                        <table class="signature">
                            <tr>
                                <td>
                                    <p>Pemohon,</p>
                                    <br><br><br>
                                    <p><strong>${item.nama_pemohon}</strong></p>
                                    <p>${item.unit_kerja}</p>
                                </td>
                                <td style="text-align: right;">
                                    <p>Mengetahui,</p>
                                    <br><br><br>
                                    <p><strong>Admin BMN</strong></p>
                                    <p>_________________________</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="no-print" style="margin-top: 30px; text-align: center;">
                        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                            Cetak Dokumen
                        </button>
                        <button onclick="window.close()" style="padding: 10px 20px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                            Tutup
                        </button>
                    </div>
                    
                    <script>
                        window.onload = function() {
                            // Auto print jika diinginkan
                            // window.print();
                        }
                    </script>
                </body>
                </html>
            `);
            printWindow.document.close();
        } else {
            alert('Gagal memuat data untuk dicetak: ' + (result.message || 'Data tidak ditemukan'));
        }
    } catch (error) {
        console.error('Error printing:', error);
        alert('Gagal mencetak dokumen: ' + error.message);
    }
}

// Fungsi untuk apply filter
function applyFilter() {
    filterStatus = document.getElementById('filter-status').value;
    filterTanggalDari = document.getElementById('filter-tanggal-dari').value;
    filterTanggalSampai = document.getElementById('filter-tanggal-sampai').value;
    
    currentPage = 1; // Reset ke halaman pertama
    loadData();
}

// Fungsi untuk reset filter
function resetFilter() {
    document.getElementById('filter-status').value = '';
    document.getElementById('filter-tanggal-dari').value = '';
    document.getElementById('filter-tanggal-sampai').value = '';
    
    filterStatus = '';
    filterTanggalDari = '';
    filterTanggalSampai = '';
    
    currentPage = 1;
    loadData();
}

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    // Set tanggal default (90 hari terakhir)
    const today = new Date();
    const ninetyDaysAgo = new Date();
    ninetyDaysAgo.setDate(today.getDate() - 90);
    
    document.getElementById('filter-tanggal-dari').valueAsDate = ninetyDaysAgo;
    document.getElementById('filter-tanggal-sampai').valueAsDate = today;
    
    // Update filter variables
    filterTanggalDari = ninetyDaysAgo.toISOString().split('T')[0];
    filterTanggalSampai = today.toISOString().split('T')[0];
    
    // Event listeners
    document.getElementById('btn-apply-filter').addEventListener('click', applyFilter);
    document.getElementById('btn-reset-filter').addEventListener('click', resetFilter);
    document.getElementById('btn-refresh').addEventListener('click', function() {
        loadData();
    });
    
    document.getElementById('btn-prev').addEventListener('click', function() {
        if (currentPage > 1) {
            currentPage--;
            loadData();
        }
    });
    
    document.getElementById('btn-next').addEventListener('click', function() {
        if (currentPage < totalPages) {
            currentPage++;
            loadData();
        }
    });
    
    // Event listener untuk modal backdrop
    const modal = document.getElementById('modal-detail-permintaan');
    if (modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === this) {
                tutupModalDetail();
            }
        });
    }
    
    // Event listener untuk tombol ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalDetail();
        }
    });
    
    // Muat data pertama kali
    loadData();
});