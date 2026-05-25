@extends('layouts.admin2')

@section('title', 'Data Kendaraan - Admin')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-angle-right text-gray-400"></i>
        <span class="ml-1 text-gray-700">Data Kendaraan</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">

    <!-- Card Filter & Search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <form method="GET" action="{{ route('admin.kendaraan.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4">

        <!-- SEARCH -->
        <div class="md:col-span-5">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kendaraan (nama / plat nomor)..."
                    class="w-full pl-10 pr-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <!-- FILTER JENIS -->
        <div class="md:col-span-4">
            <div class="relative">
                <i class="fas fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <select name="jenis"
                        class="w-full pl-10 pr-8 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenisKendaraan as $jenis)
                        <option value="{{ $jenis->id_jenis }}"
                            {{ request('jenis') == $jenis->id_jenis ? 'selected' : '' }}>
                            {{ $jenis->nama_jenis }}
                        </option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
        </div>

       <div class="md:col-span-3 flex gap-2">

        <!-- Terapkan Filter -->
        <button type="submit"
            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg
                flex items-center justify-center gap-2 font-medium">
            <i class="fas fa-search"></i>
            Terapkan Filter
        </button>

        <!-- Daftar Sopir (Modal Trigger) -->
        <button type="button"
                onclick="openSupirModal()"
                class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 py-2.5 rounded-lg
                       flex items-center justify-center gap-2 font-medium border">
            <i class="fas fa-id-card"></i>
            Daftar Sopir
        </button>

    </div>

    </form>

    </div>

    <!-- Card Tabel Kendaraan -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <!-- Header -->
        <div class="px-5 sm:px-6 py-4 border-b border-gray-200 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Daftar Kendaraan</h3>
                <p class="text-sm text-gray-600">
                    Total {{ $kendaraan->total() }} kendaraan ditemukan
                </p>
            </div>
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kendaraan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plat Nomor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($kendaraan as $item)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $loop->iteration + $kendaraan->firstItem() - 1 }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-gray-900">
                                {{ $item->nama_kendaraan }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 font-mono">
                                {{ $item->plat_nomor }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                {{ ($item->jenis->nama_jenis ?? '') === 'roda_2'
                                    ? 'bg-yellow-100 text-yellow-800'
                                    : 'bg-blue-100 text-blue-800' }}">
                                {{ strtoupper($item->jenis->nama_jenis ?? '-') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                {{ $item->status
                                    ? 'bg-green-100 text-green-800'
                                    : 'bg-red-100 text-red-800' }}">
                                {{ $item->status ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <!-- Tombol Edit -->
                                <button onclick="openEditModal({{ $item->id_kendaraan }})"
                                        class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                                    <i class="fas fa-edit mr-1.5 text-xs"></i>
                                    Edit
                                </button>
                                
                                <!-- Tombol Hapus -->
                                <button onclick="openDeleteModal({{ $item->id_kendaraan }}, '{{ $item->nama_kendaraan }}')"
                                        class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                                    <i class="fas fa-trash mr-1.5 text-xs"></i>
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-car text-4xl text-gray-300 mb-4"></i>
                                <p class="text-gray-500 text-lg font-medium">Belum ada data kendaraan</p>
                                <p class="text-gray-400 text-sm mt-1">Mulai dengan menambahkan kendaraan baru</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($kendaraan->total() > 0)
        <div class="px-5 sm:px-6 py-4 border-t border-gray-200 bg-gray-50/30">
            {{ $kendaraan->links() }}
        </div>
        @endif

    </div>
</div>

<!-- ======================== -->
<!-- MODAL EDIT KENDARAAN -->
<!-- ======================== -->
<div id="editModal" 
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto transition-opacity duration-300">
    
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        
        <!-- Modal Panel -->
        <div class="relative inline-block w-full max-w-md p-0 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            
            <!-- Header Modal -->
            <div class="px-6 py-5 border-b border-gray-200 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-blue-100 mr-3">
                            <i class="fas fa-edit text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Edit Kendaraan</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Ubah informasi kendaraan</p>
                        </div>
                    </div>
                    <button onclick="closeEditModal()"
                            class="text-gray-400 hover:text-gray-500 transition-colors p-1 hover:bg-gray-100 rounded-lg">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Form Edit -->
            <form id="editForm" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id" name="id">

                <div class="space-y-5">
                    <!-- Nama Kendaraan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nama Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="edit_nama_kendaraan"
                               name="nama_kendaraan"
                               required
                               placeholder="Contoh: Toyota Avanza"
                               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg
                                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                      bg-white transition-colors placeholder-gray-400">
                    </div>

                    <!-- Plat Nomor -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Plat Nomor <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="edit_plat_nomor"
                               name="plat_nomor"
                               required
                               placeholder="Contoh: B 1234 ABC"
                               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg
                                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                      bg-white transition-colors placeholder-gray-400">
                    </div>

                    <!-- Jenis Kendaraan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Jenis Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="edit_id_jenis"
                                    name="id_jenis"
                                    required
                                    class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg
                                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                           bg-white appearance-none transition-colors pr-10">
                                <option value="">Pilih Jenis Kendaraan</option>
                                @foreach ($jenisKendaraan as $jenis)
                                    <option value="{{ $jenis->id_jenis }}">
                                        {{ strtoupper($jenis->nama_jenis) }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Status Kendaraan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Status Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="edit_status"
                                    name="status"
                                    required
                                    class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg
                                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                           bg-white appearance-none transition-colors pr-10">
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                    <button type="button"
                            onclick="closeEditModal()"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 
                                   bg-gray-100 hover:bg-gray-200 rounded-lg border border-gray-300
                                   transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 text-sm font-medium text-white 
                                   bg-blue-600 hover:bg-blue-700 rounded-lg border border-blue-600
                                   transition-colors duration-200 flex items-center gap-2">
                        <i class="fas fa-save text-sm"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================== -->
<!-- MODAL KONFIRMASI HAPUS KENDARAAN -->
<!-- ======================== -->
<div id="deleteModal" 
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto transition-opacity duration-300">
    
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        
        <!-- Modal Panel -->
        <div class="relative inline-block w-full max-w-md p-0 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            
            <!-- Header Modal -->
            <div class="px-6 py-5 border-b border-gray-200 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-red-100 mr-3">
                            <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Hapus Kendaraan</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Tindakan ini tidak dapat dibatalkan</p>
                        </div>
                    </div>
                    <button onclick="closeDeleteModal()"
                            class="text-gray-400 hover:text-gray-500 transition-colors p-1 hover:bg-gray-100 rounded-lg">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Konten Modal -->
            <div class="p-6">
                <!-- Pesan Konfirmasi -->
                <div class="mb-6">
                    <p class="text-gray-700 mb-4">
                        Anda akan menghapus kendaraan: 
                        <span id="delete_kendaraan_nama" class="font-semibold text-red-600"></span>
                    </p>
                    <p class="text-gray-600 text-sm mb-2">
                        Untuk menghapus kendaraan ini, ketik "<span class="font-mono font-bold">bmn</span>" pada kolom di bawah:
                    </p>
                </div>

                <!-- Input Konfirmasi -->
                <div class="space-y-3">
                    <label class="block text-sm font-medium text-gray-700">
                        Ketik: <span class="font-mono font-bold">bmn</span>
                    </label>
                    <input type="text"
                           id="confirm_text"
                           placeholder="Ketik 'bmn' untuk konfirmasi"
                           class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg
                                  focus:ring-2 focus:ring-red-500 focus:border-red-500
                                  bg-white transition-colors placeholder-gray-400
                                  tracking-wider font-mono text-center"
                           oninput="checkConfirmation()"
                           autocomplete="off">
                    
                    <!-- Pesan Error -->
                    <div id="confirm_error" class="text-sm text-red-600 hidden">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <span>Konfirmasi dengan mengetik teks yang diminta</span>
                    </div>
                    
                    <!-- Pesan Success -->
                    <div id="confirm_success" class="text-sm text-green-600 hidden">
                        <i class="fas fa-check-circle mr-1"></i>
                        <span>Teks cocok! Anda dapat melanjutkan penghapusan.</span>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                    <button type="button"
                            onclick="closeDeleteModal()"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 
                                   bg-gray-100 hover:bg-gray-200 rounded-lg border border-gray-300
                                   transition-colors duration-200">
                        Batalkan
                    </button>
                    <button type="button"
                            id="delete_confirm_btn"
                            onclick="processDelete()"
                            disabled
                            class="px-5 py-2.5 text-sm font-medium text-white 
                                   bg-red-600 hover:bg-red-700 rounded-lg border border-red-600
                                   transition-colors duration-200 flex items-center gap-2
                                   opacity-50 cursor-not-allowed">
                        <i class="fas fa-trash text-sm"></i>
                        Hapus Kendaraan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================== -->
<!-- MODAL DAFTAR SUPIR (SIMPLE VERSION) -->
<!-- ======================== -->
<div id="supirModal" 
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto transition-opacity duration-300">
    
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        
        <!-- Modal Panel -->
        <div class="relative inline-block w-full max-w-4xl p-0 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            
            <!-- Header Modal -->
            <div class="px-6 py-5 border-b border-gray-200 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-blue-100 mr-3">
                            <i class="fas fa-users text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Daftar Supir</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Kelola data supir</p>
                        </div>
                    </div>
                    <button onclick="closeSupirModal()"
                            class="text-gray-400 hover:text-gray-500 transition-colors p-1 hover:bg-gray-100 rounded-lg">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Container utama -->
            <div class="p-6">
                <!-- Form Tambah Supir di atas tabel -->
                <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Tambah Supir Baru</h4>
                    
                    <!-- Form Tambah/Edit -->
                    <form id="supirForm" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" id="form_type" name="type" value="supir">
                        <input type="hidden" id="supir_id" name="id">
                        
                        <!-- Nama Supir -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Supir <span class="text-red-500">*</span>
                            </label>
                            <div class="flex gap-2">
                                <input type="text"
                                       id="nama_supir_input"
                                       name="nama_supir"
                                       required
                                       placeholder="Masukkan nama lengkap supir"
                                       class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg
                                              focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                              bg-white transition-colors placeholder-gray-400">
                                <button type="submit"
                                        id="submitSupirBtn"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg
                                               flex items-center justify-center gap-2 font-medium transition-colors duration-200 min-w-[120px]">
                                    <i class="fas fa-save text-sm"></i>
                                    <span id="submitBtnText">Simpan</span>
                                </button>
                                <button type="button"
                                        onclick="resetSupirForm()"
                                        id="cancelEditBtn"
                                        class="hidden bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2.5 rounded-lg
                                               flex items-center justify-center gap-2 font-medium transition-colors duration-200">
                                    <i class="fas fa-times"></i>
                                    Batal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Search Bar -->
                <div class="mb-6">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               id="supirSearch"
                               placeholder="Cari supir berdasarkan nama..."
                               class="w-full pl-10 pr-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500"
                               oninput="searchSupir()">
                    </div>
                </div>

                <!-- Loading Indicator -->
                <div id="supirLoading" class="text-center py-8">
                    <div class="flex justify-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                    <p class="text-gray-500 mt-2">Memuat data supir...</p>
                </div>

                <!-- Daftar Supir -->
                <div id="supirContainer" class="hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Supir</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                            </thead>
                            <tbody id="supirTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Data akan diisi oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div id="supirPagination" class="mt-4 flex justify-between items-center hidden">
                        <div class="text-sm text-gray-600">
                            Menampilkan <span id="supirStart">0</span>-<span id="supirEnd">0</span> dari <span id="supirTotal">0</span> supir
                        </div>
                        <div class="flex gap-1">
                            <button id="supirPrevBtn" 
                                    onclick="loadSupirPage(-1)"
                                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </button>
                            <span id="supirPageInfo" class="px-3 py-1.5 text-sm">Halaman 1</span>
                            <button id="supirNextBtn"
                                    onclick="loadSupirPage(1)"
                                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- No Data -->
                    <div id="supirNoData" class="text-center py-8 hidden">
                        <i class="fas fa-user text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg font-medium">Belum ada data supir</p>
                        <p class="text-gray-400 text-sm mt-1">Mulai dengan menambahkan supir baru</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================== -->
<!-- MODAL KONFIRMASI HAPUS SUPIR -->
<!-- ======================== -->
<div id="deleteSupirModal" 
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto transition-opacity duration-300">
    
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        
        <!-- Modal Panel -->
        <div class="relative inline-block w-full max-w-md p-0 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            
            <!-- Header Modal -->
            <div class="px-6 py-5 border-b border-gray-200 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-red-100 mr-3">
                            <i class="fas fa-user-times text-red-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Hapus Supir</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Tindakan ini tidak dapat dibatalkan</p>
                        </div>
                    </div>
                    <button onclick="closeDeleteSupirModal()"
                            class="text-gray-400 hover:text-gray-500 transition-colors p-1 hover:bg-gray-100 rounded-lg">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Konten Modal -->
            <div class="p-6">
                <!-- Pesan Konfirmasi -->
                <div class="mb-6">
                    <p class="text-gray-700 mb-4">
                        Anda akan menghapus supir: 
                        <span id="delete_supir_nama" class="font-semibold text-red-600"></span>
                        <br>
                        <span class="text-sm text-gray-600">(ID: <span id="delete_supir_id" class="font-mono"></span>)</span>
                    </p>
                    <p class="text-gray-600 text-sm mb-2">
                        Untuk menghapus supir ini, ketik "<span class="font-mono font-bold">hapus</span>" pada kolom di bawah:
                    </p>
                </div>

                <!-- Input Konfirmasi -->
                <div class="space-y-3">
                    <label class="block text-sm font-medium text-gray-700">
                        Ketik: <span class="font-mono font-bold">hapus</span>
                    </label>
                    <input type="text"
                           id="confirm_supir_text"
                           placeholder="Ketik 'hapus' untuk konfirmasi"
                           class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg
                                  focus:ring-2 focus:ring-red-500 focus:border-red-500
                                  bg-white transition-colors placeholder-gray-400
                                  tracking-wider font-mono text-center"
                           oninput="checkSupirConfirmation()"
                           autocomplete="off">
                    
                    <!-- Pesan Error -->
                    <div id="confirm_supir_error" class="text-sm text-red-600 hidden">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <span>Konfirmasi dengan mengetik teks yang diminta</span>
                    </div>
                    
                    <!-- Pesan Success -->
                    <div id="confirm_supir_success" class="text-sm text-green-600 hidden">
                        <i class="fas fa-check-circle mr-1"></i>
                        <span>Teks cocok! Anda dapat melanjutkan penghapusan.</span>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                    <button type="button"
                            onclick="closeDeleteSupirModal()"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 
                                   bg-gray-100 hover:bg-gray-200 rounded-lg border border-gray-300
                                   transition-colors duration-200">
                        Batalkan
                    </button>
                    <button type="button"
                            id="delete_supir_confirm_btn"
                            onclick="processDeleteSupir()"
                            disabled
                            class="px-5 py-2.5 text-sm font-medium text-white 
                                   bg-red-600 hover:bg-red-700 rounded-lg border border-red-600
                                   transition-colors duration-200 flex items-center gap-2
                                   opacity-50 cursor-not-allowed">
                        <i class="fas fa-trash text-sm"></i>
                        Hapus Supir
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================== -->
<!-- STYLE TAMBAHAN -->
<!-- ======================== -->
<style>
/* Modal styles */
#editModal, #deleteModal, #supirModal, #deleteSupirModal {
    backdrop-filter: blur(4px);
}

/* Animasi modal */
#editModal > div > div, 
#deleteModal > div > div,
#supirModal > div > div,
#deleteSupirModal > div > div {
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Animasi spinner */
.fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Loading animation */
.animate-spin {
    animation: spin 1s linear infinite;
}
</style>

<!-- ======================== -->
<!-- SCRIPT MODAL & FUNCTIONS -->
<!-- ======================== -->
<script>
// ✅ FIX 1 - PERBAIKI BASE URL
const BASE_URL = "{{ url('/admin') }}"; // PERBAIKAN DI SINI

// Variables global (bisa diakses oleh semua function)
let currentDeleteId = null;
let currentDeleteName = null;
let currentSupirDeleteId = null;
let currentSupirDeleteName = null;

// Variables for supir pagination
let currentSupirPage = 1;
let supirPerPage = 10;
let totalSupir = 0;
let supirData = [];
let currentSearchTerm = '';

// State untuk form supir
let isEditMode = false;
let originalSupirId = '';

// ============================
// ✅ FIX 2 & 3 - FUNCTION GLOBAL untuk SUPIR MODAL
// ============================

// ✅ FIX: Function harus GLOBAL karena dipanggil lewat onclick
window.openSupirModal = function () {
    document.getElementById('supirModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    resetSupirForm();
    document.getElementById('supirSearch').value = '';
    currentSearchTerm = '';
    currentSupirPage = 1;

    loadSupirData();
}

window.closeSupirModal = function () {
    document.getElementById('supirModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

window.resetSupirForm = function () {
    isEditMode = false;
    originalSupirId = '';
    
    // ✅ FIX: Gunakan null checking sebelum mengakses DOM
    const supirForm = document.getElementById('supirForm');
    if (supirForm) supirForm.reset();
    
    const formType = document.getElementById('form_type');
    if (formType) formType.value = 'supir';
    
    const supirId = document.getElementById('supir_id');
    if (supirId) supirId.value = '';
    
    const cancelBtn = document.getElementById('cancelEditBtn');
    if (cancelBtn) cancelBtn.classList.add('hidden');
    
    const submitText = document.getElementById('submitBtnText');
    if (submitText) submitText.textContent = 'Simpan';
    
    // Reset placeholder
    const namaInput = document.getElementById('nama_supir_input');
    if (namaInput) {
        namaInput.placeholder = 'Masukkan nama lengkap supir';
    }
    
    // Reset tombol submit
    const submitBtn = document.getElementById('submitSupirBtn');
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.className = 'bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg flex items-center justify-center gap-2 font-medium transition-colors duration-200 min-w-[120px]';
    }
}

window.processDeleteSupir = async function () {
    if (!currentSupirDeleteId) return;
    
    const deleteBtn = document.getElementById('delete_supir_confirm_btn');
    if (!deleteBtn) return;
    
    const originalText = deleteBtn.innerHTML;
    
    deleteBtn.disabled = true;
    deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menghapus...';
    
    try {
        // ✅ FIX: Gunakan route yang benar dengan parameter type=supir
        const url = `${BASE_URL}/kendaraan/${currentSupirDeleteId}`;
        
        const formData = new FormData();
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        formData.append('_method', 'DELETE');
        formData.append('type', 'supir'); // ✅ Parameter penting
        
        const response = await fetch(url, {
            method: 'POST', // Laravel butuh POST untuk method spoofing
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            showToast('success', result.message || 'Supir berhasil dihapus', 2000);
            closeDeleteSupirModal();
            loadSupirData(); // Refresh supir list
        } else {
            deleteBtn.disabled = false;
            deleteBtn.innerHTML = originalText;
            showToast('error', result.message || 'Gagal menghapus supir');
        }
    } catch (error) {
        console.error('Error in delete supir:', error);
        deleteBtn.disabled = false;
        deleteBtn.innerHTML = originalText;
        showToast('error', 'Terjadi kesalahan saat menghapus supir');
    }
}

window.openDeleteSupirModal = function (id, nama) {
    if (!id || !nama) {
        console.error('Invalid parameters for openDeleteSupirModal:', id, nama);
        return;
    }
    
    currentSupirDeleteId = id;
    currentSupirDeleteName = nama;
    
    // ✅ FIX: Null checking sebelum mengakses DOM
    const deleteNama = document.getElementById('delete_supir_nama');
    const deleteId = document.getElementById('delete_supir_id');
    const confirmInput = document.getElementById('confirm_supir_text');
    const errorElement = document.getElementById('confirm_supir_error');
    const successElement = document.getElementById('confirm_supir_success');
    const deleteBtn = document.getElementById('delete_supir_confirm_btn');
    const modal = document.getElementById('deleteSupirModal');
    
    if (!deleteNama || !deleteId || !confirmInput || !deleteBtn || !modal) {
        console.error('Required DOM elements not found for delete supir modal');
        return;
    }
    
    deleteNama.textContent = nama;
    deleteId.textContent = id;
    confirmInput.value = '';
    
    if (errorElement) errorElement.classList.add('hidden');
    if (successElement) successElement.classList.add('hidden');
    
    deleteBtn.disabled = true;
    deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
    deleteBtn.classList.remove('opacity-100', 'cursor-pointer');
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    setTimeout(() => {
        confirmInput.focus();
    }, 100);
}

// ✅ FUNCTION INI JUGA PERLU DITAMBAHKAN jika belum ada:
window.closeDeleteSupirModal = function () {
    const modal = document.getElementById('deleteSupirModal');
    if (modal) {
        modal.classList.add('hidden');
    }
    document.body.style.overflow = 'auto';
    currentSupirDeleteId = null;
    currentSupirDeleteName = null;
}

window.checkSupirConfirmation = function () {
    const inputText = document.getElementById('confirm_supir_text').value.trim().toLowerCase();
    const requiredText = 'hapus';
    const errorElement = document.getElementById('confirm_supir_error');
    const successElement = document.getElementById('confirm_supir_success');
    const deleteBtn = document.getElementById('delete_supir_confirm_btn');
    
    if (inputText === requiredText) {
        errorElement.classList.add('hidden');
        successElement.classList.remove('hidden');
        deleteBtn.disabled = false;
        deleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        deleteBtn.classList.add('opacity-100', 'cursor-pointer');
    } else {
        errorElement.classList.remove('hidden');
        successElement.classList.add('hidden');
        deleteBtn.disabled = true;
        deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
        deleteBtn.classList.remove('opacity-100', 'cursor-pointer');
    }
}

window.editSupir = function (id, nama) {
    if (!id || !nama) {
        console.error('Invalid parameters for editSupir:', id, nama);
        showToast('error', 'Data tidak valid untuk diedit');
        return;
    }
    
    isEditMode = true;
    originalSupirId = id;
    
    // Isi form dengan data
    const namaInput = document.getElementById('nama_supir_input');
    const supirIdInput = document.getElementById('supir_id');
    
    if (namaInput) namaInput.value = nama;
    if (supirIdInput) supirIdInput.value = id;
    
    // Update UI untuk mode edit
    const cancelBtn = document.getElementById('cancelEditBtn');
    if (cancelBtn) cancelBtn.classList.remove('hidden');
    
    const submitText = document.getElementById('submitBtnText');
    if (submitText) submitText.textContent = 'Update';
    
    if (namaInput) {
        namaInput.placeholder = 'Edit nama supir';
        namaInput.focus();
    }
}

window.searchSupir = function () {
    currentSearchTerm = document.getElementById('supirSearch').value.trim();
    currentSupirPage = 1;
    loadSupirData();
}

window.loadSupirPage = function (direction) {
    const newPage = currentSupirPage + direction;
    const totalPages = Math.ceil(totalSupir / supirPerPage);
    
    if (newPage < 1 || newPage > totalPages) return;
    
    currentSupirPage = newPage;
    renderSupirTable();
}

// ============================
// KENDARAAN MODAL FUNCTIONS (bisa tetap di dalam DOMContentLoaded)
// ============================
document.addEventListener('DOMContentLoaded', () => {
    
async function openEditModal(id) {
    try {
        document.getElementById('editModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        const url = `${BASE_URL}/kendaraan/${id}/edit`;
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();

        if (result.success && result.data) {
            const data = result.data;

            document.getElementById('edit_id').value = data.id_kendaraan;
            document.getElementById('edit_nama_kendaraan').value = data.nama_kendaraan;
            document.getElementById('edit_plat_nomor').value = data.plat_nomor;
            document.getElementById('edit_id_jenis').value = data.id_jenis;
            document.getElementById('edit_status').value = data.status.toString();

            document.getElementById('editForm').action = `${BASE_URL}/kendaraan/${data.id_kendaraan}`;
        } else {
            showToast('error', result.message || 'Gagal mengambil data kendaraan');
            closeEditModal();
        }
    } catch (error) {
        showToast('error', 'Terjadi kesalahan saat mengambil data kendaraan');
        closeEditModal();
    }
}

window.openEditModal = openEditModal; // Jadikan global

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

window.closeEditModal = closeEditModal; // Jadikan global

function openDeleteModal(id, nama) {
    currentDeleteId = id;
    currentDeleteName = nama;
    
    document.getElementById('delete_kendaraan_nama').textContent = nama;
    document.getElementById('confirm_text').value = '';
    document.getElementById('confirm_error').classList.add('hidden');
    document.getElementById('confirm_success').classList.add('hidden');
    
    const deleteBtn = document.getElementById('delete_confirm_btn');
    deleteBtn.disabled = true;
    deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
    deleteBtn.classList.remove('opacity-100', 'cursor-pointer');
    
    document.getElementById('deleteModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    setTimeout(() => {
        document.getElementById('confirm_text').focus();
    }, 100);
}

window.openDeleteModal = openDeleteModal; // Jadikan global

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentDeleteId = null;
    currentDeleteName = null;
}

window.closeDeleteModal = closeDeleteModal; // Jadikan global

function checkConfirmation() {
    const inputText = document.getElementById('confirm_text').value.trim().toLowerCase();
    const requiredText = 'bmn';
    const errorElement = document.getElementById('confirm_error');
    const successElement = document.getElementById('confirm_success');
    const deleteBtn = document.getElementById('delete_confirm_btn');
    
    if (inputText === requiredText) {
        errorElement.classList.add('hidden');
        successElement.classList.remove('hidden');
        deleteBtn.disabled = false;
        deleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        deleteBtn.classList.add('opacity-100', 'cursor-pointer');
    } else {
        errorElement.classList.remove('hidden');
        successElement.classList.add('hidden');
        deleteBtn.disabled = true;
        deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
        deleteBtn.classList.remove('opacity-100', 'cursor-pointer');
    }
}

window.checkConfirmation = checkConfirmation; // Jadikan global

// ============================
// SUPIR DATA MANAGEMENT
// ============================
window.loadSupirData = async function () {
    try {
        showSupirLoading(true);
        
        const searchTerm = currentSearchTerm;
        // ✅ FIX: URL yang benar ke /admin/supir/list
        const url = `${BASE_URL}/supir/list${searchTerm ? `?search=${encodeURIComponent(searchTerm)}` : ''}`;
        
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success && result.data) {
            supirData = result.data;
            totalSupir = supirData.length;
            renderSupirTable();
        } else {
            showSupirNoData();
        }
    } catch (error) {
        console.error('Error loading supir data:', error);
        showToast('error', 'Gagal memuat data supir');
        showSupirNoData();
    } finally {
        showSupirLoading(false);
    }
}

function renderSupirTable() {
    const tableBody = document.getElementById('supirTableBody');
    if (!tableBody) return;
    
    const startIndex = (currentSupirPage - 1) * supirPerPage;
    const endIndex = Math.min(startIndex + supirPerPage, totalSupir);
    const pageData = supirData.slice(startIndex, endIndex);
    
    if (pageData.length === 0) {
        showSupirNoData();
        return;
    }
    
    tableBody.innerHTML = '';
    
    pageData.forEach((supir, index) => {
        const rowNumber = startIndex + index + 1;
        const supirId = supir.id || supir.id_supir || 'N/A';
        const supirNama = supir.nama_supir || supir.nama || 'N/A';
        
        // Escape quotes untuk JavaScript string
        const safeNama = supirNama.replace(/'/g, "\\'").replace(/"/g, '\\"');
        
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50 transition-colors duration-150';
        row.innerHTML = `
        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">${rowNumber}</td>
        <td class="px-4 py-3 whitespace-nowrap">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-user text-blue-600 text-sm"></i>
                </div>
                <span class="font-medium text-gray-900">
                    ${supirNama}
                </span>
            </div>
        </td>
        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
            <div class="flex items-center space-x-2">
                <button
                    onclick="editSupir('${supirId}', '${safeNama}')"
                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md
                        text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-200">
                    <i class="fas fa-edit mr-1"></i> Edit
                </button>
                <button
                    onclick="openDeleteSupirModal('${supirId}', '${safeNama}')"
                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md
                        text-white bg-red-600 hover:bg-red-700 transition-colors duration-200">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </div>
        </td>
    `;
        tableBody.appendChild(row);
    });
    
    updateSupirPagination();
    document.getElementById('supirContainer').classList.remove('hidden');
    document.getElementById('supirNoData').classList.add('hidden');
}

function updateSupirPagination() {
    const totalPages = Math.ceil(totalSupir / supirPerPage);
    const startIndex = (currentSupirPage - 1) * supirPerPage + 1;
    const endIndex = Math.min(startIndex + supirPerPage - 1, totalSupir);
    
    document.getElementById('supirStart').textContent = startIndex;
    document.getElementById('supirEnd').textContent = endIndex;
    document.getElementById('supirTotal').textContent = totalSupir;
    document.getElementById('supirPageInfo').textContent = `Halaman ${currentSupirPage}`;
    
    const prevBtn = document.getElementById('supirPrevBtn');
    const nextBtn = document.getElementById('supirNextBtn');
    
    prevBtn.disabled = currentSupirPage === 1;
    nextBtn.disabled = currentSupirPage === totalPages;
    
    if (totalSupir > supirPerPage) {
        document.getElementById('supirPagination').classList.remove('hidden');
    } else {
        document.getElementById('supirPagination').classList.add('hidden');
    }
}

function showSupirLoading(show) {
    const loading = document.getElementById('supirLoading');
    if (show) {
        loading.classList.remove('hidden');
        document.getElementById('supirContainer').classList.add('hidden');
        document.getElementById('supirNoData').classList.add('hidden');
    } else {
        loading.classList.add('hidden');
    }
}

function showSupirNoData() {
    document.getElementById('supirContainer').classList.add('hidden');
    document.getElementById('supirNoData').classList.remove('hidden');
    document.getElementById('supirPagination').classList.add('hidden');
}

// ============================
// AJAX FORM SUBMISSION
// ============================
// Form Edit Kendaraan
document.getElementById('editForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    formData.append('_method', 'PUT');

    const url = this.action;
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';

    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (result.success) {
            showToast('success', result.message || 'Data kendaraan berhasil diperbarui', 2000);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            closeEditModal();
            setTimeout(() => window.location.reload(), 2000);
        } else {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            showToast('error', result.message || 'Gagal menyimpan data');
        }
    } catch (error) {
        console.error('Error in update:', error);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        showToast('error', 'Terjadi kesalahan saat menyimpan data');
    }
});

// ============================
// FORM SUPIR (TAMBAH & EDIT) — FIXED VERSION
// ============================
document.getElementById('supirForm')?.addEventListener('submit', async function (e) {
    // ✅ FIX: Mencegah submit event yang tidak trusted
    if (e.cancelable) {
        e.preventDefault();
        e.stopImmediatePropagation(); // Menghentikan semua event handler lain
    }
    
    // ✅ FIX: Gunakan return false untuk metode lama
    const namaInput = document.getElementById('nama_supir_input');
    if (!namaInput) {
        showToast('error', 'Input nama supir tidak ditemukan');
        return false;
    }

    const namaSupir = namaInput.value.trim();
    if (!namaSupir) {
        showToast('error', 'Nama supir harus diisi');
        return false;
    }

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!csrf) {
        showToast('error', 'CSRF token tidak ditemukan');
        return false;
    }

    const formData = new FormData();
    formData.append('_token', csrf);
    formData.append('type', 'supir'); // ✅ Parameter penting untuk controller
    formData.append('nama_supir', namaSupir);

    let url, method;
    
    // ============================
    // MODE EDIT
    // ============================
    if (isEditMode && originalSupirId) {
        url = `${BASE_URL}/kendaraan/${originalSupirId}`; // ✅ Route yang benar
        method = 'POST'; // Untuk Laravel method spoofing
        formData.append('_method', 'PUT');
        formData.append('id_supir', originalSupirId);
    }
    // ============================
    // MODE TAMBAH
    // ============================
    else {
        url = `${BASE_URL}/kendaraan`; // ✅ Route yang benar
        method = 'POST';
        
        // Auto-generate ID supir
        const timestamp = Date.now();
        const random = Math.floor(Math.random() * 1000);
        const autoId = `SP${timestamp}${random}`.substring(0, 20);
        formData.append('id_supir', autoId);
    }

    const submitBtn = document.getElementById('submitSupirBtn');
    const originalText = submitBtn?.innerHTML || 'Simpan';

    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
    }

    try {
        console.log('Mengirim data supir ke:', url);
        console.log('Method:', method);
        console.log('FormData entries:');
        for (let pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }

        const response = await fetch(url, {
            method: method,
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
                // ❌ JANGAN set Content-Type untuk FormData
            }
        });

        console.log('Response status:', response.status);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('Response error text:', errorText);
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        const result = await response.json();
        console.log('Response result:', result);

        if (result.success) {
            const message = isEditMode ? 'Data supir berhasil diperbarui' : 'Supir berhasil ditambahkan';
            showToast('success', result.message || message, 2000);

            resetSupirForm();
            loadSupirData();
            
            // ✅ FIX: Auto fokus ke input setelah berhasil
            setTimeout(() => {
                const input = document.getElementById('nama_supir_input');
                if (input) input.focus();
            }, 100);
        } else {
            showToast('error', result.message || 'Gagal menyimpan data supir');
        }
    } catch (err) {
        console.error('Supir submit error:', err);
        if (err.message.includes('NetworkError')) {
            showToast('error', 'Koneksi jaringan bermasalah. Periksa koneksi internet Anda.');
        } else {
            showToast('error', 'Terjadi kesalahan: ' + err.message);
        }
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }
    
    // ✅ FIX: Kembalikan false untuk mencegah form submission default
    return false;
});

// ============================
// DELETE FUNCTIONS
// ============================
async function processDelete() {
    if (!currentDeleteId) return;
    
    const deleteBtn = document.getElementById('delete_confirm_btn');
    const originalText = deleteBtn.innerHTML;
    
    deleteBtn.disabled = true;
    deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menghapus...';
    
    try {
        const url = `${BASE_URL}/kendaraan/${currentDeleteId}`;

        const response = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (result.success) {
            showToast('success', result.message || 'Kendaraan berhasil dihapus', 2000);
            closeDeleteModal();
            setTimeout(() => window.location.reload(), 1500);
        } else {
            deleteBtn.disabled = false;
            deleteBtn.innerHTML = originalText;
            showToast('error', result.message || 'Gagal menghapus kendaraan');
        }
    } catch (error) {
        console.error('Error in delete:', error);
        deleteBtn.disabled = false;
        deleteBtn.innerHTML = originalText;
        showToast('error', 'Terjadi kesalahan saat menghapus kendaraan');
    }
}

window.processDelete = processDelete; // Jadikan global

async function processDeleteSupir() {
    if (!currentSupirDeleteId) return;
    
    const deleteBtn = document.getElementById('delete_supir_confirm_btn');
    const originalText = deleteBtn.innerHTML;
    
    deleteBtn.disabled = true;
    deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menghapus...';
    
    try {
        const url = `${BASE_URL}/kendaraan/${currentSupirDeleteId}?type=supir`;
        
        const response = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('success', result.message || 'Supir berhasil dihapus', 2000);
            closeDeleteSupirModal();
            loadSupirData(); // Refresh supir list
        } else {
            deleteBtn.disabled = false;
            deleteBtn.innerHTML = originalText;
            showToast('error', result.message || 'Gagal menghapus supir');
        }
    } catch (error) {
        console.error('Error in delete supir:', error);
        deleteBtn.disabled = false;
        deleteBtn.innerHTML = originalText;
        showToast('error', 'Terjadi kesalahan saat menghapus supir');
    }
}

window.processDeleteSupir = processDeleteSupir; // Jadikan global

// ============================
// TOAST NOTIFICATION
// ============================
function showToast(type, message, duration = 3000) {
    const oldToast = document.getElementById('global-toast');
    if (oldToast) oldToast.remove();
    
    const colors = {
        success: { bg: 'bg-green-500', icon: 'fa-check-circle', title: 'Berhasil!' },
        error: { bg: 'bg-red-500', icon: 'fa-exclamation-circle', title: 'Error!' },
        warning: { bg: 'bg-yellow-500', icon: 'fa-exclamation-triangle', title: 'Peringatan!' },
        info: { bg: 'bg-blue-500', icon: 'fa-info-circle', title: 'Informasi' }
    };
    
    const config = colors[type] || colors.info;
    
    const toast = document.createElement('div');
    toast.id = 'global-toast';
    toast.className = `fixed top-4 right-4 z-50 max-w-sm w-full transform transition-all duration-300 translate-x-full opacity-0`;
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
                        <p class="text-sm opacity-90 mt-1">${message}</p>
                    </div>
                    <button onclick="closeToast()" 
                            class="ml-4 text-white opacity-70 hover:opacity-100 transition-opacity">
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
        progressBar.style.transition = `width ${duration}ms linear`;
        progressBar.style.width = '0%';
    }, 50);
    
    const timeoutId = setTimeout(() => closeToast(), duration);
    toast.dataset.timeoutId = timeoutId;
}

function closeToast() {
    const toast = document.getElementById('global-toast');
    if (!toast) return;
    
    if (toast.dataset.timeoutId) {
        clearTimeout(parseInt(toast.dataset.timeoutId));
    }
    
    toast.classList.remove('translate-x-0', 'opacity-100');
    toast.classList.add('translate-x-full', 'opacity-0');
    
    setTimeout(() => {
        if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
        }
    }, 300);
}

window.showToast = showToast; // Jadikan global
window.closeToast = closeToast; // Jadikan global

// ============================
// EVENT LISTENERS
// ============================
// Tutup modal saat klik di luar
document.querySelectorAll('[id$="Modal"]').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            const modalId = this.id;
            if (modalId === 'supirModal') {
                closeSupirModal();
            } else if (modalId === 'editModal') {
                closeEditModal();
            } else if (modalId === 'deleteModal') {
                closeDeleteModal();
            } else if (modalId === 'deleteSupirModal') {
                closeDeleteSupirModal();
            }
        }
    });
});

// Tutup modal dengan ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modals = ['edit', 'delete', 'supir', 'deleteSupir'];
        for (const modal of modals) {
            const modalEl = document.getElementById(`${modal}Modal`);
            if (modalEl && !modalEl.classList.contains('hidden')) {
                const closeFunc = `close${modal.charAt(0).toUpperCase() + modal.slice(1)}`;
                if (typeof window[closeFunc] === 'function') {
                    window[closeFunc]();
                    break;
                }
            }
        }
    }
});

// Submit input dengan Enter
document.getElementById('confirm_text')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const deleteBtn = document.getElementById('delete_confirm_btn');
        if (!deleteBtn.disabled) processDelete();
    }
});

document.getElementById('confirm_supir_text')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const deleteBtn = document.getElementById('delete_supir_confirm_btn');
        if (!deleteBtn.disabled) processDeleteSupir();
    }
});

// Supir search dengan debounce
let searchTimeout;
document.getElementById('supirSearch')?.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        searchSupir();
    }, 300);
});

// Submit form supir dengan Enter
document.getElementById('nama_supir_input')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('supirForm').dispatchEvent(new Event('submit'));
    }
});

console.log('DOM Content Loaded - Data Kendaraan with Supir Management ready');

}); // END DOMContentLoaded
</script>

@endsection