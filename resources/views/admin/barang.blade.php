@extends('layouts.admin2')

@section('title', 'Data Barang - Admin')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-angle-right text-gray-400"></i>
        <span class="ml-1 text-gray-700">Data Barang</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">

    <!-- Card untuk filter dan search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <!-- Search and Filter -->
        <form method="GET" class="space-y-4 sm:space-y-0">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                {{-- SEARCH --}}
                <div class="sm:col-span-5 lg:col-span-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" 
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari barang berdasarkan nama atau kode..."
                               class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 placeholder-gray-500">
                    </div>
                </div>

                {{-- FILTER KATEGORI --}}
                <div class="sm:col-span-4 lg:col-span-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-filter text-gray-400"></i>
                        </div>
                        <select name="kategori"
                                class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 appearance-none bg-white">
                            <option value="">Semua Kategori</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </div>
                    </div>
                </div>

                {{-- BUTTON EXPORT --}}
                <div class="sm:col-span-3 lg:col-span-5 flex flex-col sm:flex-row gap-2 sm:gap-3">
                    <button type="submit"
                            class="flex-1 sm:flex-none bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-4 py-2.5 text-sm transition-all duration-200 flex items-center justify-center shadow-sm hover:shadow">
                        <i class="fas fa-search mr-2"></i>
                        Terapkan Filter
                    </button>
                    
                    <div class="relative">
                        <button type="button"
                                id="exportDropdownBtn"
                                class="w-full bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg px-4 py-2.5 text-sm transition-all duration-200 flex items-center justify-center shadow-sm hover:shadow">
                            <i class="fas fa-file-export mr-2"></i>
                            <span class="whitespace-nowrap">Cetak Data</span>
                            <i class="fas fa-chevron-down ml-2 text-xs"></i>
                        </button>

                        <div id="exportDropdown" 
                             class="hidden absolute right-0 mt-2 w-44 bg-white rounded-lg shadow-xl border border-gray-200 z-50 overflow-hidden">
                            <a href="{{ route('admin.barang.pdf') }}" 
                               target="_blank"
                               class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-100 transition-colors duration-150">
                                <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                                Export PDF
                            </a>
                            <a href="{{ route('admin.barang.excel') }}"
                               class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-150">
                                <i class="fas fa-file-excel text-green-500 mr-2"></i>
                                Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Reset Filter --}}
            @if(request('search') || request('kategori'))
            <div class="pt-3 border-t border-gray-100">
                <a href="{{ route('admin.barang.daftarbarang') }}"
                   class="inline-flex items-center text-sm text-gray-600 hover:text-gray-800 transition-colors duration-200">
                    <i class="fas fa-times-circle mr-1.5"></i>
                    Reset semua filter
                </a>
            </div>
            @endif
        </form>
    </div>

    <!-- Card utama untuk tabel -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header card -->
        <div class="px-5 sm:px-6 py-4 border-b border-gray-200 bg-gray-50/50">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Barang</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        Total {{ $barang->total() }} barang ditemukan
                    </p>
                </div>
                <div class="text-sm text-gray-600 bg-gray-100 px-3 py-1.5 rounded-lg">
                    @if($barang->total() > 0)
                        <span class="hidden sm:inline">Menampilkan</span>
                        <span class="font-medium text-gray-900">{{ $barang->firstItem() }} - {{ $barang->lastItem() }}</span>
                        dari <span class="font-medium text-gray-900">{{ $barang->total() }}</span> barang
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
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            No
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Kode Barang
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Nama Barang
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Satuan
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Kategori
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Stok
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody id="barangTableBody" class="bg-white divide-y divide-gray-200">
                    @include('admin.partials.barang-table', ['barang' => $barang])
                </tbody>
            </table>
        </div>

        <!-- Footer dengan pagination -->
        @if($barang->total() > 0)
            <div class="px-5 sm:px-6 py-4 border-t border-gray-200 bg-gray-50/30">
                @php
                    $current = $barang->currentPage();
                    $last = $barang->lastPage();

                    // Tentukan window (max 3 halaman)
                    $start = max(1, $current - 1);
                    $end = min($last, $start + 2);

                    // Koreksi jika halaman mendekati akhir
                    if ($end - $start < 2) {
                        $start = max(1, $end - 2);
                    }
                @endphp

                <!-- Custom Pagination -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <!-- Info jumlah data -->
                    <div class="text-sm text-gray-600">
                        Halaman <span class="font-medium text-gray-900">{{ $current }}</span> dari <span class="font-medium text-gray-900">{{ $last }}</span>
                    </div>

                    <!-- Page Buttons -->
                    <div class="flex items-center space-x-1">
                        {{-- Tombol Previous --}}
                        <a
                            href="{{ $barang->previousPageUrl() ?? '#' }}"
                            class="px-3 py-1.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200
                                {{ $barang->onFirstPage() ? 'opacity-50 cursor-not-allowed hover:bg-white' : '' }}"
                        >
                            <i class="fas fa-chevron-left text-sm"></i>
                        </a>

                        {{-- Window Number Pages --}}
                        @for ($i = $start; $i <= $end; $i++)
                            @if ($i == $current)
                                <span class="px-3.5 py-1.5 bg-blue-600 text-white font-medium rounded-lg">{{ $i }}</span>
                            @else
                                <a
                                    href="{{ $barang->url($i) }}"
                                    class="px-3.5 py-1.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200 font-medium"
                                >
                                    {{ $i }}
                                </a>
                            @endif
                        @endfor

                        {{-- Tombol Next --}}
                        <a
                            href="{{ $barang->nextPageUrl() ?? '#' }}"
                            class="px-3 py-1.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200
                                {{ $current == $last ? 'opacity-50 cursor-not-allowed hover:bg-white' : '' }}"
                        >
                            <i class="fas fa-chevron-right text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Tampilan kosong -->
            <div class="px-5 sm:px-6 py-12 text-center">
                <div class="mx-auto w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-box text-blue-400 text-2xl"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2">Belum ada data barang</h4>
                <p class="text-gray-500 mb-6">Mulai dengan menambahkan barang pertama Anda</p>
                <button onclick="document.querySelector('[x-data] button').click()"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Barang Baru
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 backdrop-blur-sm"></div>

        <!-- Modal panel -->
        <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            <!-- Header -->
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-semibold text-gray-900">
                    <i class="fas fa-edit mr-2 text-blue-600"></i>
                    Edit Barang
                </h3>
                <button onclick="closeEditModal()" 
                        class="text-gray-400 hover:text-gray-500 transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <!-- Nama Barang -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Barang <span class="text-red-500">*</span>
                        </label>
                        <input id="edit_nama" 
                               type="text" 
                               name="nama_barang" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                    </div>

                    <!-- Satuan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Satuan <span class="text-red-500">*</span>
                        </label>
                        <input id="edit_satuan" 
                               type="text" 
                               name="satuan" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input id="edit_stock" 
                               type="number" 
                               name="stock" 
                               min="0"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm">
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="edit_kategori" 
                                name="id_kategori" 
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white text-sm">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Barang -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Status Barang <span class="text-red-500">*</span>
                        </label>
                        <select id="edit_status" 
                                name="stat_barang" 
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white text-sm">
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <!-- Footer buttons -->
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                    <button type="button"
                            onclick="closeEditModal()"
                            class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors duration-200 flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Delete -->
<div id="deleteModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 backdrop-blur-sm"></div>

        <!-- Modal panel -->
        <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            <!-- Header with warning icon -->
            <div class="text-center mb-4">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-3">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-1">
                    Hapus Barang
                </h3>
                <p class="text-gray-500 text-sm">
                    Tindakan ini tidak dapat dibatalkan
                </p>
            </div>

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="mb-4">
                    <p class="text-gray-700 mb-3 text-center">
                        Untuk menghapus barang ini, ketik <span class="font-bold text-red-600">"bmn"</span> pada kolom di bawah:
                    </p>
                    
                    <input type="text"
                           id="delete_confirm"
                           placeholder="Ketik: bmn"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors placeholder-gray-400 text-center font-medium tracking-wide text-sm">
                    
                    <input type="hidden" id="delete_kode">
                    
                    <p class="text-xs text-gray-500 mt-2 text-center">
                        Konfirmasi dengan mengetik teks yang diminta
                    </p>
                </div>

                <!-- Footer buttons -->
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                    <button type="button"
                            onclick="closeDeleteModal()"
                            class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                        Batalkan
                    </button>
                    <button type="submit"
                            id="deleteSubmitBtn"
                            disabled
                            class="px-4 py-2.5 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <i class="fas fa-trash"></i>
                        Hapus Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let debounceTimer = null;

function triggerRealtimeSearch() {
    const searchValue = document.querySelector('input[name="search"]').value;
    const kategori = document.querySelector('select[name="kategori"]').value;

    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {
        fetch(`{{ route('admin.barang.search.ajax') }}?search=${searchValue}&kategori=${kategori}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('barangTableBody').innerHTML = data.html;
            });
    }, 500);
}

// Event search realtime
document.querySelector('input[name="search"]')
        .addEventListener('input', triggerRealtimeSearch);

// Event filter kategori realtime
document.querySelector('select[name="kategori"]')
        .addEventListener('change', triggerRealtimeSearch);

// Export dropdown toggle
document.addEventListener('DOMContentLoaded', function() {
    const exportBtn = document.getElementById('exportDropdownBtn');
    const exportDropdown = document.getElementById('exportDropdown');
    
    if (exportBtn && exportDropdown) {
        exportBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            exportDropdown.classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!exportBtn.contains(e.target) && !exportDropdown.contains(e.target)) {
                exportDropdown.classList.add('hidden');
            }
        });
        
        // Close dropdown on item click
        exportDropdown.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                exportDropdown.classList.add('hidden');
            });
        });
    }
});

function openEditModal(button) {
    // Ambil data dari tombol
    const kode      = button.getAttribute('data-kode');
    const nama      = button.getAttribute('data-nama');
    const satuan    = button.getAttribute('data-satuan');
    const stock     = button.getAttribute('data-stock');
    const kategori  = button.getAttribute('data-kategori');

    // Set action form
    document.getElementById('editForm').action = "/admin/barang/" + kode;

    // Set value ke input modal
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_satuan').value = satuan;
    document.getElementById('edit_stock').value = stock;
    document.getElementById('edit_kategori').value = kategori;

    // Tampilkan modal
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function openDeleteModal(button) {
    const kode = button.getAttribute('data-kode');

    // Set action form via route() Laravel
    const url = "{{ route('admin.barang.destroy', ':kode') }}".replace(':kode', kode);
    document.getElementById('deleteForm').action = url;

    document.getElementById('delete_confirm').value = "";
    document.getElementById('deleteSubmitBtn').disabled = true;

    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Disable tombol hapus jika input tidak "bmn"
document.getElementById('delete_confirm').addEventListener('input', function () {
    const btn = document.getElementById('deleteSubmitBtn');
    btn.disabled = (this.value.trim().toLowerCase() !== 'bmn');
});

</script>

@endsection