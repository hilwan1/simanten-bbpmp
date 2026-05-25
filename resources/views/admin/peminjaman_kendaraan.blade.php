@extends('layouts.admin2')

@section('title', 'Peminjaman Kendaraan - Admin')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-angle-right text-gray-400"></i>
        <span class="ml-1 text-gray-700">Peminjaman Kendaraan</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">
    <!-- Alert Success/Error -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <div class="flex">
                <div class="py-1">
                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                </div>
                <div>
                    <p class="font-bold">Sukses</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <div class="flex">
                <div class="py-1">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                </div>
                <div>
                    <p class="font-bold">Error</p>
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- FILTER -->
    <div class="bg-white rounded-xl shadow-md">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Filter Peminjaman</h3>
        </div>

        <div class="p-6">
            <form method="GET" action="{{ route('admin.peminjaman.index') }}">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>
                        <label class="text-sm font-medium">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                               class="w-full border rounded-lg px-4 py-2">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                               class="w-full border rounded-lg px-4 py-2">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Cari</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Nama pegawai / kendaraan"
                               class="w-full border rounded-lg px-4 py-2">
                    </div>

                    <div class="flex items-end gap-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full">
                            <i class="fas fa-filter"></i> Terapkan
                        </button>
                        <a href="{{ route('admin.peminjaman.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded-lg w-full text-center">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b flex justify-between">
            <h3 class="text-lg font-semibold">Daftar Peminjaman</h3>
            <span class="text-sm text-gray-500">
                {{ $peminjaman->total() }} data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pegawai</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keperluan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kendaraan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supir</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($peminjaman as $p)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $p->id_peminjaman }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex flex-col">
                                <span>{{ $p->start_date->format('d M Y') }}</span>
                                <span class="text-gray-400 text-xs">s/d</span>
                                <span>{{ $p->end_date->format('d M Y') }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $p->pegawai->nama_lengkap ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $p->keperluan }}
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <ul class="space-y-1">
                                @foreach($p->detail as $d)
                                    <li class="flex items-center gap-2">
                                        <i class="fas fa-car text-gray-400 text-xs"></i>
                                        {{ $d->kendaraan->nama_kendaraan ?? '-' }}
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <ul class="space-y-1">
                                @foreach($p->detail as $d)
                                    <li class="flex items-center gap-2">
                                        <i class="fas fa-user text-gray-400 text-xs"></i>
                                        {{ $d->supir->nama_supir ?? '-' }}
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($p->status=='diproses') bg-yellow-100 text-yellow-800
                                @elseif($p->status=='disetujui') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($p->status === 'pending')
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    class="edit-btn bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-3 py-2 rounded-lg"
                                    data-id="{{ $p->id_peminjaman }}"
                                    title="Edit Peminjaman"
                                >
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.peminjaman.approve') }}">
                                    @csrf
                                    <input type="hidden" name="id_peminjaman" value="{{ $p->id_peminjaman }}">
                                    <button class="bg-green-50 hover:bg-green-100 text-green-700 px-3 py-2 rounded-lg">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.peminjaman.reject') }}">
                                    @csrf
                                    <input type="hidden" name="id_peminjaman" value="{{ $p->id_peminjaman }}">
                                    <button class="bg-red-50 hover:bg-red-100 text-red-700 px-3 py-2 rounded-lg">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-10 text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2"></i><br>
                            Belum ada data peminjaman
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t">
            {{ $peminjaman->links() }}
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div id="editModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <h2 class="text-lg font-semibold mb-4">Edit Peminjaman Kendaraan</h2>
                
                <!-- Alert Area -->
                <div id="alertContainer" class="hidden mb-4"></div>

                <form id="editForm">
                    @csrf
                    <input type="hidden" name="id_peminjaman" id="id_peminjaman">

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-sm font-medium">Tanggal Mulai <span class="text-red-500">*</span></label>
                            <input type="date" name="start_date" id="start_date"
                                class="w-full border rounded px-3 py-2 text-sm">
                            <span id="start_date_error" class="text-red-500 text-xs hidden"></span>
                        </div>
                        <div>
                            <label class="text-sm font-medium">Tanggal Selesai <span class="text-red-500">*</span></label>
                            <input type="date" name="end_date" id="end_date"
                                class="w-full border rounded px-3 py-2 text-sm">
                            <span id="end_date_error" class="text-red-500 text-xs hidden"></span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="text-sm font-medium">Detail Kendaraan & Supir <span class="text-red-500">*</span></label>
                        <span id="detail_error" class="text-red-500 text-xs hidden"></span>
                    </div>
                    
                    <div id="detailWrapper" class="space-y-3"></div>

                    <button type="button" id="addRow"
                        class="mt-3 text-sm text-blue-600 hover:underline flex items-center gap-1">
                        <i class="fas fa-plus text-xs"></i> Tambah Kendaraan
                    </button>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" id="closeModal"
                            class="px-4 py-2 text-sm bg-gray-100 rounded hover:bg-gray-200 transition">
                            Batal
                        </button>
                        <button type="submit" id="submitBtn"
                            class="px-4 py-2 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700 transition flex items-center gap-2">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let kendaraanList = [];
let supirList = [];

function detailRow(kendaraanId = '', supirId = '') {
    return `
    <div class="flex gap-2 items-center detail-row">
        <div class="w-1/2">
            <select name="detail[][id_kendaraan]" class="detail-kendaraan border rounded px-3 py-2 text-sm w-full">
                <option value="">Pilih Kendaraan</option>
                ${kendaraanList.map(k =>
                    `<option value="${k.id_kendaraan}" ${k.id_kendaraan == kendaraanId ? 'selected' : ''}>
                        ${k.nama_kendaraan}
                    </option>`).join('')}
            </select>
            <span class="kendaraan-error text-red-500 text-xs hidden"></span>
        </div>

        <div class="w-1/2">
            <select name="detail[][id_supir]" class="detail-supir border rounded px-3 py-2 text-sm w-full">
                <option value="">Pilih Supir</option>
                ${supirList.map(s =>
                    `<option value="${s.id_supir}" ${s.id_supir == supirId ? 'selected' : ''}>
                        ${s.nama_supir}
                    </option>`).join('')}
            </select>
            <span class="supir-error text-red-500 text-xs hidden"></span>
        </div>

        <button type="button" class="removeRow text-red-500 hover:text-red-700">
            <i class="fas fa-trash"></i>
        </button>
    </div>
    `;
}

function showAlert(message, type = 'success') {
    const alertContainer = document.getElementById('alertContainer');
    const alertClass = type === 'success' ? 
        'bg-green-100 border-l-4 border-green-500 text-green-700' : 
        'bg-red-100 border-l-4 border-red-500 text-red-700';
    
    alertContainer.innerHTML = `
        <div class="${alertClass} p-4 rounded">
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-3"></i>
                <div>
                    <p class="font-bold">${type === 'success' ? 'Sukses' : 'Error'}</p>
                    <p>${message}</p>
                </div>
            </div>
        </div>
    `;
    alertContainer.classList.remove('hidden');
    
    if (type === 'success') {
        setTimeout(() => {
            alertContainer.classList.add('hidden');
        }, 5000);
    }
}

function clearErrors() {
    // Clear field errors
    ['start_date_error', 'end_date_error', 'detail_error'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    });
    
    // Clear detail errors
    document.querySelectorAll('.kendaraan-error, .supir-error').forEach(el => {
        el.classList.add('hidden');
    });
    
    // Clear alert
    const alertContainer = document.getElementById('alertContainer');
    if (alertContainer) alertContainer.classList.add('hidden');
}

function formatDateForInput(dateString) {
    // Jika dateString sudah dalam format YYYY-MM-DD, return langsung
    if (dateString.match(/^\d{4}-\d{2}-\d{2}$/)) {
        return dateString;
    }
    
    // Jika berupa timestamp atau format lain, parse dengan Carbon/moment
    const date = new Date(dateString);
    if (isNaN(date.getTime())) {
        return dateString; // return as is jika invalid
    }
    
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    
    return `${year}-${month}-${day}`;
}

document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        const id = btn.dataset.id;
        const submitBtn = document.getElementById('submitBtn');
        
        try {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';
            submitBtn.disabled = true;
            
            // PERBAIKAN: Gunakan URL langsung dengan route yang benar
            const url = `/admin/peminjaman/${id}/edit`;
            const res = await fetch(url);
            const data = await res.json();

            if (!res.ok) throw new Error('Gagal memuat data');
            
            kendaraanList = data.kendaraan;
            supirList = data.supir;

            // Format tanggal untuk input
            const startDate = formatDateForInput(data.peminjaman.start_date);
            const endDate = formatDateForInput(data.peminjaman.end_date);

            document.getElementById('id_peminjaman').value = data.peminjaman.id_peminjaman;
            document.getElementById('start_date').value = startDate;
            document.getElementById('end_date').value = endDate;

            const wrapper = document.getElementById('detailWrapper');
            wrapper.innerHTML = '';

            if (data.peminjaman.detail && data.peminjaman.detail.length > 0) {
                data.peminjaman.detail.forEach(d => {
                    wrapper.insertAdjacentHTML(
                        'beforeend',
                        detailRow(d.id_kendaraan, d.id_supir)
                    );
                });
            } else {
                wrapper.insertAdjacentHTML('beforeend', detailRow());
            }

            // Add change listener to dates
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            
            startDateInput.addEventListener('change', function() {
                endDateInput.min = this.value;
                if (endDateInput.value && endDateInput.value < this.value) {
                    endDateInput.value = this.value;
                }
            });
            
            endDateInput.addEventListener('change', function() {
                if (startDateInput.value && this.value < startDateInput.value) {
                    this.value = startDateInput.value;
                }
            });

            // Set min date for end date
            endDateInput.min = startDate;

            clearErrors();
            
            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
        } catch (error) {
            console.error('Error loading data:', error);
            showAlert('Gagal memuat data peminjaman: ' + error.message, 'error');
        } finally {
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Simpan';
            submitBtn.disabled = false;
        }
    });
});

document.getElementById('addRow').onclick = () => {
    document.getElementById('detailWrapper')
        .insertAdjacentHTML('beforeend', detailRow());
};

document.addEventListener('click', e => {
    if (e.target.closest('.removeRow')) {
        const row = e.target.closest('.detail-row');
        const rows = document.querySelectorAll('.detail-row');
        if (rows.length > 1) {
            row.remove();
        } else {
            showAlert('Minimal harus ada 1 kendaraan', 'error');
        }
    }
});

document.getElementById('closeModal').onclick = () => {
    const modal = document.getElementById('editModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    clearErrors();
};

// Close modal on outside click
document.getElementById('editModal').addEventListener('click', (e) => {
    if (e.target.id === 'editModal') {
        document.getElementById('closeModal').click();
    }
});

function collectFormData() {
    const formData = {
        id_peminjaman: document.getElementById('id_peminjaman').value,
        start_date: document.getElementById('start_date').value,
        end_date: document.getElementById('end_date').value,
        detail: []
    };

    // Collect detail rows
    const rows = document.querySelectorAll('.detail-row');
    rows.forEach(row => {
        const kendaraanSelect = row.querySelector('.detail-kendaraan');
        const supirSelect = row.querySelector('.detail-supir');
        
        if (kendaraanSelect && kendaraanSelect.value) {
            const detail = {
                id_kendaraan: kendaraanSelect.value,
                id_supir: supirSelect ? supirSelect.value || null : null
            };
            formData.detail.push(detail);
        }
    });

    return formData;
}

document.getElementById('editForm').addEventListener('submit', async e => {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    
    try {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        submitBtn.disabled = true;
        clearErrors();
        
        // Collect data from form
        const formData = collectFormData();
        
        console.log('Sending data:', formData); // Debug log
        
        // Validate at least one detail
        if (formData.detail.length === 0) {
            showAlert('Minimal 1 kendaraan harus dipilih', 'error');
            document.getElementById('detail_error').textContent = 'Minimal 1 kendaraan harus dipilih';
            document.getElementById('detail_error').classList.remove('hidden');
            return;
        }

        // PERBAIKAN: Gunakan URL langsung dengan route yang benar
        const url = `{{ route('admin.peminjaman.update') }}`;
        const res = await fetch(url, {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        const result = await res.json();
        console.log('Server response:', result); // Debug log
        
        if (result.success) {
            showAlert(result.message, 'success');
            
            if (result.tanggal_berubah) {
                setTimeout(() => {
                    showAlert('Data berhasil diubah. Halaman akan direfresh...', 'success');
                }, 100);
            }
            
            // Reload after 2 seconds
            setTimeout(() => {
                location.reload();
            }, 2000);
            
        } else {
            if (result.errors) {
                // Display field errors
                Object.keys(result.errors).forEach(field => {
                    // Handle general field errors
                    if (field === 'detail') {
                        const errorElement = document.getElementById('detail_error');
                        if (errorElement) {
                            errorElement.textContent = result.errors[field][0];
                            errorElement.classList.remove('hidden');
                        }
                    } else {
                        const errorElement = document.getElementById(`${field}_error`);
                        if (errorElement) {
                            errorElement.textContent = result.errors[field][0];
                            errorElement.classList.remove('hidden');
                        }
                    }
                    
                    // Handle detail index errors (detail.0.id_kendaraan)
                    if (field.startsWith('detail.')) {
                        const match = field.match(/detail\.(\d+)\.(\w+)/);
                        if (match) {
                            const [, index, subfield] = match;
                            const rows = document.querySelectorAll('.detail-row');
                            if (rows[index]) {
                                const errorSpan = rows[index].querySelector(`.${subfield}-error`);
                                if (errorSpan) {
                                    errorSpan.textContent = result.errors[field][0];
                                    errorSpan.classList.remove('hidden');
                                }
                            }
                        }
                    }
                });
                
                showAlert('Periksa kembali form yang diisi', 'error');
            } else {
                showAlert(result.message || 'Terjadi kesalahan', 'error');
            }
        }
        
    } catch (error) {
        console.error('Network error:', error);
        showAlert('Terjadi kesalahan jaringan: ' + error.message, 'error');
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

// Initialize date validation
document.addEventListener('DOMContentLoaded', function() {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    
    if (startDate && endDate) {
        startDate.addEventListener('change', function() {
            endDate.min = this.value;
            if (endDate.value && endDate.value < this.value) {
                endDate.value = this.value;
            }
        });
        
        endDate.addEventListener('change', function() {
            if (startDate.value && this.value < startDate.value) {
                this.value = startDate.value;
            }
        });
    }
});
</script>

@endsection