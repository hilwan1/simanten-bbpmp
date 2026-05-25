@extends('layouts.admin2')

@section('title', 'Data Permintaan - Admin')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-angle-right text-gray-400"></i>
        <span class="ml-1 text-gray-700">Data Permintaan</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">

    <!-- Card Filter -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Filter Permintaan</h3>
        </div>
        
        <div class="p-6">
            <form action="{{ route('admin.permintaan.index') }}" method="GET" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    
                    <!-- Filter Tanggal Mulai -->
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-alt mr-1"></i> Tanggal Mulai
                        </label>
                        <input type="date" 
                               id="start_date" 
                               name="start_date" 
                               value="{{ request('start_date') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    
                    <!-- Filter Tanggal Akhir -->
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-alt mr-1"></i> Tanggal Akhir
                        </label>
                        <input type="date" 
                               id="end_date" 
                               name="end_date" 
                               value="{{ request('end_date') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    
                    <!-- Search Global -->
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-search mr-1"></i> Cari
                        </label>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari kode, nama pegawai, unit kerja..."
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    
                    <!-- Tombol Aksi -->
                    <div class="flex items-end space-x-2">
                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                            <i class="fas fa-filter"></i>
                            Terapkan
                        </button>
                        <button type="button" 
                                onclick="resetFilter()"
                                class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                            <i class="fas fa-redo"></i>
                            Reset
                        </button>
                    </div>
                </div>
                
                @if(request()->hasAny(['start_date', 'end_date', 'search']))
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-info-circle"></i>
                            <span>Filter aktif:</span>
                            @if(request('start_date'))
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                                    Dari: {{ request('start_date') }}
                                </span>
                            @endif
                            @if(request('end_date'))
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                                    Sampai: {{ request('end_date') }}
                                </span>
                            @endif
                            @if(request('search'))
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                                    Pencarian: "{{ request('search') }}"
                                </span>
                            @endif
                        </div>
                        <span class="text-sm text-gray-500">
                            {{ $permintaan->total() }} data ditemukan
                        </span>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Card utama untuk tabel -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header card -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">Daftar Permintaan</h3>
                <div class="text-sm text-gray-600">
                    @if($permintaan->total() > 0)
                        Menampilkan {{ $permintaan->firstItem() }} - {{ $permintaan->lastItem() }} dari {{ $permintaan->total() }} permintaan
                    @else
                        0 data ditemukan
                    @endif
                </div>
            </div>
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Permintaan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Kerja</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pegawai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($permintaan as $p)
                <tr class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $p->kode_permintaan }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d F Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $p->pegawai->TimKerja->nama_timker ?? 'Tidak ada' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $p->pegawai->nama_lengkap ?? 'Tidak ada' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $p->detail->sum('jumlah') }} barang
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div class="flex items-center gap-3">
                            <button 
                                class="detail-btn bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2"
                                title="Detail"
                                data-json='@json($p)'
                            >
                                <i class="fas fa-eye"></i>
                                <span class="hidden sm:inline">Detail</span>
                            </button>

                            @if ($p->status === 'diproses')
                            <!-- SETUJU -->
                            <button 
                                class="approve-btn bg-green-50 hover:bg-green-100 text-green-700 px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2"
                                title="Setujui"
                                data-id="{{ $p->kode_permintaan }}"
                            >
                                <i class="fas fa-check"></i>
                                <span class="hidden sm:inline">Setujui</span>
                            </button>

                            <!-- TOLAK -->
                            <button 
                                class="reject-btn bg-red-50 hover:bg-red-100 text-red-700 px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2"
                                title="Tolak"
                                data-id="{{ $p->kode_permintaan }}"
                            >
                                <i class="fas fa-times"></i>
                                <span class="hidden sm:inline">Tolak</span>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            </table>
        </div>

        <!-- Footer dengan pagination -->
        @if($permintaan->total() > 0)
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Halaman {{ $permintaan->currentPage() }} dari {{ $permintaan->lastPage() }}
                    </div>
                    
                    <div class="flex space-x-2">
                        {{-- Tombol Previous --}}
                        <a
                            href="{{ $permintaan->previousPageUrl() ?? '#' }}"
                            class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 transition-colors duration-200
                                {{ $permintaan->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}"
                        >
                            <i class="fas fa-chevron-left"></i>
                        </a>

                        {{-- Pagination Numbers --}}
                        @php
                            $current = $permintaan->currentPage();
                            $last = $permintaan->lastPage();
                            $start = max(1, $current - 1);
                            $end = min($last, $start + 2);
                            
                            if ($end - $start < 2) {
                                $start = max(1, $end - 2);
                            }
                        @endphp

                        @for ($i = $start; $i <= $end; $i++)
                            @if ($i == $current)
                                <span class="px-3 py-1 bg-blue-600 text-white rounded">{{ $i }}</span>
                            @else
                                <a
                                    href="{{ $permintaan->url($i) }}"
                                    class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 transition-colors duration-200"
                                >
                                    {{ $i }}
                                </a>
                            @endif
                        @endfor

                        {{-- Tombol Next --}}
                        <a
                            href="{{ $permintaan->nextPageUrl() ?? '#' }}"
                            class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 transition-colors duration-200
                                {{ $current == $last ? 'opacity-50 cursor-not-allowed' : '' }}"
                        >
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Tampilan kosong -->
            <div class="px-6 py-12 text-center">
                <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-inbox text-gray-400 text-2xl"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2">Belum ada data permintaan</h4>
                <p class="text-gray-500">
                    @if(request()->hasAny(['start_date', 'end_date', 'search']))
                        Tidak ada data yang sesuai dengan filter yang diterapkan
                    @else
                        Semua permintaan akan muncul di sini
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

<!-- MODAL DETAIL -->
<div id="modalDetail" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 backdrop-blur-sm" onclick="closeModal()"></div>

        <!-- Modal panel -->
        <div class="inline-block w-full max-w-4xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            <!-- Header -->
            <div class="flex items-center justify-between mb-4 pb-4 border-b">
                <h3 class="text-xl font-semibold text-gray-900">
                    <i class="fas fa-file-alt mr-2 text-blue-600"></i>
                    Detail Permintaan
                </h3>
                <button onclick="closeModal()" 
                        class="text-gray-400 hover:text-gray-500 transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <!-- MODE VIEW -->
            <div id="viewMode">
                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-600 mb-1">
                            <i class="fas fa-barcode mr-1"></i> Kode Permintaan
                        </p>
                        <p class="font-semibold text-gray-900 text-lg" id="viewKode"></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-600 mb-1">
                            <i class="fas fa-calendar-alt mr-1"></i> Tanggal
                        </p>
                        <p class="font-semibold text-gray-900" id="viewTanggal"></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-600 mb-1">
                            <i class="fas fa-user mr-1"></i> Pegawai
                        </p>
                        <p class="font-semibold text-gray-900" id="viewPegawai"></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-600 mb-1">
                            <i class="fas fa-building mr-1"></i> Unit Kerja
                        </p>
                        <p class="font-semibold text-gray-900" id="viewUnitKerja"></p>
                    </div>
                </div>

                <!-- Keterangan -->
                <div class="mb-6">
                    <p class="text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sticky-note mr-1"></i> Keterangan
                    </p>
                    <div id="viewKeterangan" class="text-gray-700 bg-gray-50 p-4 rounded-lg border border-gray-200 italic">
                        <!-- Keterangan akan diisi di sini -->
                    </div>
                </div>

                <!-- Daftar Barang -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">
                        <i class="fas fa-boxes mr-2"></i> Daftar Barang
                    </h4>
                    <div id="viewBarang" class="overflow-x-auto border border-gray-200 rounded-lg">
                        <!-- Tabel barang akan diisi oleh JavaScript -->
                    </div>
                </div>
            </div>

            <!-- MODE EDIT -->
            <div id="editMode" class="hidden">
                <input type="hidden" id="editKode">
                
                <!-- Keterangan Edit -->
                <div class="mb-6">
                    <label for="editKeterangan" class="block text-sm font-medium text-gray-700 mb-2">
                        Keterangan
                    </label>
                    <textarea 
                    id="editKeterangan" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    rows="3"
                    placeholder="Opsional - Masukkan keterangan jika perlu">
                </textarea>
                </div>
                
                <!-- Daftar Barang Edit -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-boxes mr-2"></i> Daftar Barang
                        </h4>
                        <button id="btnAddBarang" 
                                type="button"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2 text-sm">
                            <i class="fas fa-plus"></i>
                            Tambah Barang
                        </button>
                    </div>
                    <div id="editBarang" class="border border-gray-200 rounded-lg overflow-hidden">
                        <!-- Tabel edit barang akan diisi oleh JavaScript -->
                    </div>
                </div>

                <!-- Button Simpan -->
                <div class="flex justify-end mb-4">
                    <button class="btnSave bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg transition-colors duration-200 flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </div>

            <!-- FOOTER MODAL -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <button id="btnEdit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg transition-colors duration-200 flex items-center gap-2 text-sm">
                    <i class="fas fa-edit"></i>
                    Edit Permintaan
                </button>
                <button onclick="closeModal()" 
                        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2.5 rounded-lg transition-colors duration-200 flex items-center gap-2 text-sm">
                    <i class="fas fa-times"></i>
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const barangList = {!! json_encode($barangList->values()) !!};
</script>

<script>
const modal = document.getElementById('modalDetail');
const viewMode = document.getElementById('viewMode');
const editMode = document.getElementById('editMode');
const btnEdit = document.getElementById('btnEdit');

function closeModal() {
    modal.classList.add('hidden');
}

function resetFilter() {
    document.getElementById('start_date').value = '';
    document.getElementById('end_date').value = '';
    document.getElementById('search').value = '';
    document.getElementById('filterForm').submit();
}

// Validasi tanggal
document.getElementById('end_date').addEventListener('change', function() {
    const startDate = document.getElementById('start_date').value;
    const endDate = this.value;
    
    if (startDate && endDate && startDate > endDate) {
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan',
            text: 'Tanggal akhir tidak boleh lebih kecil dari tanggal mulai',
        });
        this.value = '';
    }
});

// buka modal
document.querySelectorAll('.detail-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const data = JSON.parse(this.dataset.json);

        // isi mode view
        document.getElementById('viewKode').innerText = data.kode_permintaan;
        document.getElementById('viewTanggal').innerText = data.tanggal;
        document.getElementById('viewPegawai').innerText = data.pegawai?.nama_lengkap || '-';
        document.getElementById('viewUnitKerja').innerText = data.pegawai?.TimKerja?.nama_timker || '-';
        document.getElementById('viewKeterangan').innerText = data.keterangan || '-';

        let tableHTML = `
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diminta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
        `;
        
        data.detail.forEach(d => {
            tableHTML += `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${d.barang.nama_barang}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${d.jumlah}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${d.barang.stock}</td>
                </tr>
            `;
        });

        tableHTML += `
                    </tbody>
                </table>
            </div>
        `;

        document.getElementById('viewBarang').innerHTML = tableHTML;

        // isi mode edit
        document.getElementById('editKode').value = data.kode_permintaan;
        document.getElementById('editKeterangan').value = data.keterangan || '';

        let barangEdit = `
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diminta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        data.detail.forEach((d, index) => {
            barangEdit += `
                <tr class="barang-row" data-index="${index}">
                    <td class="px-6 py-4">
                        <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 barang-select">
                            ${barangList.map(b => `
                                <option value="${b.nama_barang}" 
                                    data-stock="${b.stock}"
                                    ${b.nama_barang === d.barang.nama_barang ? "selected" : ""}>
                                    ${b.nama_barang}
                                </option>
                            `).join('')}
                        </select>
                    </td>
                    <td class="px-6 py-4">
                        <input type="number" min="1" class="border border-gray-300 rounded-lg px-3 py-2 w-24 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 barang-jumlah" value="${d.jumlah}">
                    </td>
                    <td class="px-6 py-4 stok-display">${d.barang.stock}</td>
                    <td class="px-6 py-4">
                        <button type="button" class="hapusBarang bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        barangEdit += `
                    </tbody>
                </table>
            </div>
        `;

        document.getElementById('editBarang').innerHTML = barangEdit;
        modal.classList.remove('hidden');
    });
});

// Toggle mode edit/view
btnEdit.addEventListener('click', function () {
    if (btnEdit.innerHTML.includes("Edit")) {
        viewMode.classList.add('hidden');
        editMode.classList.remove('hidden');
        btnEdit.innerHTML = '<i class="fas fa-arrow-left"></i> Kembali';
        btnEdit.classList.remove("bg-yellow-500", "hover:bg-yellow-600");
        btnEdit.classList.add("bg-blue-500", "hover:bg-blue-600");
    } else {
        editMode.classList.add('hidden');
        viewMode.classList.remove('hidden');
        btnEdit.innerHTML = '<i class="fas fa-edit"></i> Edit';
        btnEdit.classList.remove("bg-blue-500", "hover:bg-blue-600");
        btnEdit.classList.add("bg-yellow-500", "hover:bg-yellow-600");
    }
});

// Hapus item pada mode edit dengan SweetAlert2
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("hapusBarang") || e.target.closest(".hapusBarang")) {
        const row = e.target.closest(".barang-row");
        const barangName = row.querySelector('.barang-select').value;
        
        Swal.fire({
            title: 'Hapus Barang?',
            html: `
                <div class="text-left">
                    <p class="text-gray-700 mb-2">Anda akan menghapus:</p>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                        <p class="font-semibold text-red-800">${barangName}</p>
                    </div>
                    <p class="text-sm text-gray-600 mt-3">Barang ini akan dihapus dari permintaan.</p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-xl shadow-xl',
                title: 'text-xl font-semibold text-gray-900',
                htmlContainer: 'text-gray-600',
                confirmButton: 'px-6 py-2.5 rounded-lg font-medium border border-red-700',
                cancelButton: 'px-6 py-2.5 rounded-lg font-medium border border-gray-600'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                row.remove();
                Swal.fire({
                    title: 'Terhapus!',
                    text: 'Barang berhasil dihapus dari permintaan',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#10b981',
                    timer: 1500,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'rounded-xl shadow-xl',
                        title: 'text-xl font-semibold text-gray-900'
                    }
                });
            }
        });
    }
});

// Tambah barang baru
document.getElementById('btnAddBarang').addEventListener('click', function () {
    const tbody = document.querySelector('#editBarang table tbody');
    const newRow = document.createElement('tr');
    newRow.className = "barang-row";

    newRow.innerHTML = `
        <td class="px-6 py-4">
            <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 barang-select">
                ${barangList.map(b => `
                    <option value="${b.nama_barang}" data-stock="${b.stock}">${b.nama_barang}</option>
                `).join('')}
            </select>
        </td>
        <td class="px-6 py-4">
            <input type="number" min="1" class="border border-gray-300 rounded-lg px-3 py-2 w-24 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 barang-jumlah" value="1">
        </td>
        <td class="px-6 py-4 stok-display">
            ${barangList[0].stock}
        </td>
        <td class="px-6 py-4">
            <button type="button" class="hapusBarang bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg transition-colors duration-200">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;

    tbody.appendChild(newRow);
});

// Update stok saat memilih barang
document.addEventListener("change", function (e) {
    if (e.target.classList.contains("barang-select")) {
        const stock = e.target.selectedOptions[0].dataset.stock;
        const row = e.target.closest(".barang-row");
        row.querySelector(".stok-display").innerText = stock;
    }
});

// Simpan perubahan dengan SweetAlert2
document.addEventListener('click', function (e) {
    if (!e.target.closest('.btnSave')) return;

    const kode_permintaan = document.getElementById('editKode').value;
    const keteranganInput = document.getElementById('editKeterangan').value;

    const rows = document.querySelectorAll('#editBarang .barang-row');
    let barang = [];
    let valid = true;
    let errorMessage = '';

    for (let row of rows) {
        const select = row.querySelector('.barang-select');
        const jumlah = parseInt(row.querySelector('.barang-jumlah').value);
        const stok = parseInt(row.querySelector('.stok-display').innerText);

        if (jumlah > stok) {
            valid = false;
            errorMessage = `Jumlah untuk barang "${select.value}" (${jumlah}) tidak boleh melebihi stok (${stok})`;
            break;
        }

        barang.push({
            nama: select.value,
            jumlah: jumlah
        });
    }

    if (!valid) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: errorMessage,
            confirmButtonText: 'OK'
        });
        return;
    }

    Swal.fire({
        title: 'Simpan Perubahan?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal',
        showLoaderOnConfirm: true,
        preConfirm: () => {
            if (barang.length === 0) {
                Swal.showValidationMessage('Minimal harus ada 1 barang');
                return false;
            }

            const payload = {
                kode_permintaan: kode_permintaan,
                keterangan: keteranganInput.trim() || '',
                barang: barang
            };

            return fetch("{{ route('admin.permintaan.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .catch(() => {
                Swal.showValidationMessage('Gagal terhubung ke server');
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed && result.value?.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: result.value.message || 'Data berhasil disimpan'
            }).then(() => {
                location.reload();
            });
        }
    });
});

// SETUJU dengan SweetAlert2
document.querySelectorAll('.approve-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const kodePermintaan = this.dataset.id;
        
        Swal.fire({
            title: 'Setujui Permintaan?',
            html: `
                <div class="text-left">
                    <p class="text-gray-700 mb-3">Anda akan menyetujui permintaan dengan kode:</p>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                        <p class="font-semibold text-blue-800">${kodePermintaan}</p>
                    </div>
                    <p class="text-sm text-gray-600">Tindakan ini akan mengurangi stok barang yang diminta.</p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-xl shadow-xl',
                title: 'text-xl font-semibold text-gray-900',
                htmlContainer: 'text-gray-600',
                confirmButton: 'px-6 py-2.5 rounded-lg font-medium border border-green-700',
                cancelButton: 'px-6 py-2.5 rounded-lg font-medium border border-gray-600'
            },
            buttonsStyling: false,
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return fetch("{{ route('admin.permintaan.approve') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ kode_permintaan: kodePermintaan })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(response.statusText);
                    }
                    return response.json();
                })
                .catch(error => {
                    Swal.showValidationMessage(
                        `Request failed: ${error}`
                    );
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: result.value.message || 'Permintaan berhasil disetujui',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#10b981',
                    customClass: {
                        popup: 'rounded-xl shadow-xl',
                        title: 'text-xl font-semibold text-gray-900',
                        confirmButton: 'px-6 py-2.5 rounded-lg font-medium border border-green-700'
                    },
                    buttonsStyling: false
                }).then(() => {
                    location.reload();
                });
            }
        });
    });
});

// TOLAK dengan SweetAlert2
document.querySelectorAll('.reject-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const kodePermintaan = this.dataset.id;
        
        Swal.fire({
            title: 'Tolak Permintaan?',
            html: `
                <div class="text-left">
                    <p class="text-gray-700 mb-3">Anda akan menolak permintaan dengan kode:</p>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                        <p class="font-semibold text-red-800">${kodePermintaan}</p>
                    </div>
                    <p class="text-sm text-gray-600">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-xl shadow-xl',
                title: 'text-xl font-semibold text-gray-900',
                htmlContainer: 'text-gray-600',
                confirmButton: 'px-6 py-2.5 rounded-lg font-medium border border-red-700',
                cancelButton: 'px-6 py-2.5 rounded-lg font-medium border border-gray-600'
            },
            buttonsStyling: false,
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return fetch("{{ route('admin.permintaan.reject') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ kode_permintaan: kodePermintaan })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(response.statusText);
                    }
                    return response.json();
                })
                .catch(error => {
                    Swal.showValidationMessage(
                        `Request failed: ${error}`
                    );
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Ditolak!',
                    text: result.value.message || 'Permintaan berhasil ditolak',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#10b981',
                    customClass: {
                        popup: 'rounded-xl shadow-xl',
                        title: 'text-xl font-semibold text-gray-900',
                        confirmButton: 'px-6 py-2.5 rounded-lg font-medium border border-green-700'
                    },
                    buttonsStyling: false
                }).then(() => {
                    location.reload();
                });
            }
        });
    });
});
</script>

<style>
/* Custom styling untuk SweetAlert2 */
.swal2-popup {
    border-radius: 1rem !important;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
}

.swal2-title {
    font-size: 1.25rem !important;
    font-weight: 600 !important;
    color: #1f2937 !important;
    margin-bottom: 1rem !important;
}

.swal2-html-container {
    font-size: 0.875rem !important;
    color: #6b7280 !important;
    line-height: 1.5 !important;
}

.swal2-confirm, .swal2-cancel {
    padding: 0.625rem 1.5rem !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    border-radius: 0.5rem !important;
    transition: all 0.2s ease-in-out !important;
    border-width: 1px !important;
}

.swal2-confirm:hover, .swal2-cancel:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.swal2-confirm:active, .swal2-cancel:active {
    transform: translateY(0);
}

/* Warna border untuk tombol spesifik */
.swal2-confirm.swal2-styled {
    border-color: rgba(0, 0, 0, 0.1) !important;
}

.swal2-cancel.swal2-styled {
    border-color: rgba(0, 0, 0, 0.1) !important;
}
</style>

@endsection