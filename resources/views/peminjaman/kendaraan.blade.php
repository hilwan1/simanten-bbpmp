@extends('layouts.app')

@section('title', 'Peminjaman Alat Transportasi')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Tombol Kembali / Breadcrumb -->
        <div class="mb-6">
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="inline-flex items-center text-sm text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Peminjaman Kendaraan</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Form Peminjaman Kendaraan</h2>
                <p class="text-red-600 text-sm">Isi sesuai data peminjaman</p>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                    <p class="font-semibold mb-2"><i class="fas fa-exclamation-triangle mr-2"></i>Terdapat kesalahan:</p>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('peminjaman.kendaraan.store') }}" method="POST" id="formPeminjaman">
                @csrf

                <!-- Data Pemohon Section -->
                <div class="mb-8">
                    <h3 class="text-md font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-user-circle text-blue-500 mr-2"></i> Data Pemohon
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Unit Kerja -->
                        <div>
                            <label class="block text-gray-900 text-sm font-medium mb-2">
                                Unit Kerja <span class="text-red-500">*</span>
                            </label>
                            <select name="id_timker" 
                                    id="unit_kerja"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 bg-white text-gray-900"
                                    required>
                                <option value="" class="text-gray-500">Pilih Unit Kerja</option>
                                @foreach($timKerja as $tim)
                                    <option value="{{ $tim->id_timker }}">{{ $tim->nama_timker }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Nama Pegawai -->
                        <div>
                            <label class="block text-gray-900 text-sm font-medium mb-2">
                                Nama Pegawai <span class="text-red-500">*</span>
                            </label>
                            <select name="id_pegawai" 
                                    id="nama_pegawai"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 bg-white text-gray-900"
                                    required
                                    disabled>
                                <option value="" class="text-gray-500">Pilih Unit Kerja terlebih dahulu</option>
                            </select>
                        </div>

                        <!-- Tanggal Mulai -->
                        <div>
                            <label class="block text-gray-900 text-sm font-medium mb-2">
                                Tanggal Mulai <span class="text-red-500">*</span>
                            </label>
                            <input type="date" 
                                   name="tanggal_mulai" 
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 bg-white text-gray-900"
                                   required>
                        </div>

                        <!-- Tanggal Selesai -->
                        <div>
                            <label class="block text-gray-900 text-sm font-medium mb-2">
                                Tanggal Selesai <span class="text-red-500">*</span>
                            </label>
                            <input type="date" 
                                   name="tanggal_selesai" 
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 bg-white text-gray-900"
                                   required>
                        </div>
                    </div>
                </div>

                <!-- Pilih Kendaraan Section -->
<div class="mb-8">
    <h3 class="text-md font-semibold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-car text-green-500 mr-2"></i> Pilih Kendaraan 
        <span class="ml-2 text-sm text-gray-500">(Bisa pilih lebih dari satu)</span>
    </h3>
    
    <!-- Filter Jenis Kendaraan -->
    <div class="mb-6">
        <label class="block text-gray-900 text-sm font-medium mb-2">
            Filter Berdasarkan Jenis Kendaraan
        </label>
        <div class="flex flex-wrap gap-2 mb-6" id="filter-container">
            <button type="button" 
                    class="filter-jenis px-4 py-2.5 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition duration-200 flex items-center gap-2"
                    data-jenis="all">
                <i class="fas fa-th-large text-sm"></i>
                Semua
            </button>
            <button type="button" 
                    class="filter-jenis px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition duration-200 flex items-center gap-2"
                    data-jenis="Sedan">
                <i class="fas fa-car text-sm"></i>
                Sedan
            </button>
            <button type="button" 
                    class="filter-jenis px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition duration-200 flex items-center gap-2"
                    data-jenis="Sepeda Motor">
                <i class="fas fa-motorcycle text-sm"></i>
                Motor
            </button>
            <button type="button" 
                    class="filter-jenis px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition duration-200 flex items-center gap-2"
                    data-jenis="Minibus">
                <i class="fas fa-bus text-sm"></i>
                Minibus
            </button>
            <button type="button" 
                    class="filter-jenis px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition duration-200 flex items-center gap-2"
                    data-jenis="Micro Bus">
                <i class="fas fa-bus-alt text-sm"></i>
                Micro Bus
            </button>
            <button type="button" 
                    class="filter-jenis px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition duration-200 flex items-center gap-2"
                    data-jenis="Pickup">
                <i class="fas fa-truck-pickup text-sm"></i>
                Pickup
            </button>
            <button type="button" 
                    class="filter-jenis px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition duration-200 flex items-center gap-2"
                    data-jenis="Mobil Work Shop/Services">
                <i class="fas fa-tools text-sm"></i>
                Workshop
            </button>
        </div>
        
        <!-- Info Filter Aktif & Counter -->
        <div id="filter-info" class="text-sm text-gray-600 mb-4 hidden">
            <i class="fas fa-filter mr-1"></i>
            Menampilkan: <span id="active-filter" class="font-medium">Semua kendaraan</span>
        </div>
        
        <!-- Counter Kendaraan Terpilih -->
        <div id="selected-counter" class="text-sm text-blue-600 mb-4 hidden">
            <i class="fas fa-check-circle mr-1"></i>
            <span id="selected-count">0</span> kendaraan terpilih
        </div>
    </div>
    
    <!-- Daftar Kendaraan -->
    @if(!empty($kendaraan))
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="container-kendaraan">
            @foreach($kendaraan as $item)
            <label class="vehicle-card block cursor-pointer kendaraan-item" data-jenis="{{ $item['jenis'] }}">
                <!-- PERUBAHAN: Ganti type radio menjadi checkbox untuk multiple selection -->
                <input type="checkbox" 
                       name="kendaraan_id[]" 
                       value="{{ $item['id'] }}" 
                       class="hidden kendaraan-checkbox" 
                       data-jenis="{{ $item['jenis'] }}"
                       data-nama="{{ $item['nama_kendaraan'] }}"
                       data-plat="{{ $item['plat_nomor'] }}">
                <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-blue-400 hover:shadow-md transition-all duration-200 h-full flex flex-col">
                    <!-- Vehicle Header -->
                    <div class="flex items-start justify-between mb-4">
                        <!-- Vehicle Icon -->
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center" 
                             style="background-color: {{ $item['status'] == 'tersedia' ? '#d1fae5' : '#fee2e2' }}">
                            @switch($item['jenis'])
                                @case('Sedan')
                                    <i class="fas fa-car text-xl {{ $item['status'] == 'tersedia' ? 'text-green-600' : 'text-red-600' }}"></i>
                                    @break
                                @case('Sepeda Motor')
                                    <i class="fas fa-motorcycle text-xl {{ $item['status'] == 'tersedia' ? 'text-green-600' : 'text-red-600' }}"></i>
                                    @break
                                @case('Minibus')
                                @case('Micro Bus')
                                    <i class="fas fa-bus text-xl {{ $item['status'] == 'tersedia' ? 'text-green-600' : 'text-red-600' }}"></i>
                                    @break
                                @case('Pickup')
                                    <i class="fas fa-truck-pickup text-xl {{ $item['status'] == 'tersedia' ? 'text-green-600' : 'text-red-600' }}"></i>
                                    @break
                                @case('Mobil Work Shop/Services')
                                    <i class="fas fa-tools text-xl {{ $item['status'] == 'tersedia' ? 'text-green-600' : 'text-red-600' }}"></i>
                                    @break
                                @default
                                    <i class="fas fa-car text-xl {{ $item['status'] == 'tersedia' ? 'text-green-600' : 'text-red-600' }}"></i>
                            @endswitch
                        </div>
                        
                        <!-- Status Badge -->
                        @if($item['status'] == 'tersedia')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1.5"></i> Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1.5"></i> {{ ucfirst($item['status']) }}
                            </span>
                        @endif
                    </div>
                    
                    <!-- Vehicle Info -->
                    <div class="flex-grow">
                        <div class="mb-2">
                            <h4 class="font-bold text-gray-900 text-lg mb-1">{{ $item['nama_kendaraan'] }}</h4>
                            <div class="flex items-center text-gray-600 mb-2">
                                <i class="fas fa-tag text-xs mr-2"></i>
                                <span class="text-sm">{{ $item['jenis'] }}</span>
                            </div>
                        </div>
                        
                        <!-- Plat Nomor -->
                        <div class="mb-3">
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-credit-card text-sm mr-2"></i>
                                <span class="font-mono font-medium">{{ $item['plat_nomor'] }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Select Indicator -->
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">
                                <i class="far fa-hand-pointer mr-1"></i>
                                Klik untuk memilih
                            </span>
                            <!-- Check indicator -->
                            <div class="w-5 h-5 border border-gray-300 rounded flex items-center justify-center checkbox-indicator">
                                <!-- Check icon akan muncul saat dicentang -->
                            </div>
                        </div>
                    </div>
                </div>
            </label>
            @endforeach
        </div>
        
        <!-- Summary Selected Vehicles -->
        <div id="selected-vehicles-summary" class="mt-4 p-4 bg-blue-50 rounded-lg hidden">
            <h4 class="font-medium text-blue-800 mb-2 flex items-center">
                <i class="fas fa-list-check mr-2"></i>
                Kendaraan yang Dipilih:
            </h4>
            <div id="selected-vehicles-list" class="space-y-2">
                <!-- List kendaraan akan ditampilkan di sini -->
            </div>
        </div>
        
        @if(empty($kendaraan))
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-car text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Kendaraan Tersedia</h3>
            <p class="text-gray-500">Semua kendaraan sedang dipinjam. Silakan coba lagi nanti.</p>
        </div>
        @endif
    @else
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-yellow-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Data Kendaraan Belum Tersedia</h3>
            <p class="text-gray-500">Silakan hubungi administrator untuk menambahkan data kendaraan.</p>
        </div>
    @endif
</div>



                <!-- Keperluan Section -->
                <div class="mb-8">
                    <h3 class="text-md font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-clipboard-list text-purple-500 mr-2"></i> Keperluan
                    </h3>
                    
                    <div>
                        <label class="block text-gray-900 text-sm font-medium mb-2">
                            Deskripsi Keperluan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="keperluan" 
                                  rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 bg-white text-gray-900"
                                  placeholder="Jelaskan tujuan dan keperluan penggunaan kendaraan..."
                                  required></textarea>
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Contoh: Kunjungan monitoring ke sekolah binaan di wilayah Bandung Selatan
                        </p>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-info-circle text-blue-500 mr-1"></i>
                            Pastikan data yang diisi sudah benar sebelum submit
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="reset" 
                                    class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition duration-200 flex items-center">
                                <i class="fas fa-redo mr-2"></i> Reset Form
                            </button>
                            
                            <button type="submit" 
                                    class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition duration-200 shadow-sm flex items-center">
                                <i class="fas fa-paper-plane mr-2"></i> Submit Peminjaman
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== PAGE LOADED - PEMINJAMAN KENDARAAN (MULTIPLE) ===');
    
    // Variabel global
    let selectedVehicles = [];
    let dateChangeTimeout;
    
    // Elemen utama
    const tanggalMulai = document.querySelector('input[name="tanggal_mulai"]');
    const tanggalSelesai = document.querySelector('input[name="tanggal_selesai"]');
    const containerKendaraan = document.getElementById('container-kendaraan');
    const filterInfo = document.getElementById('filter-info');
    const activeFilterText = document.getElementById('active-filter');
    const selectedCounter = document.getElementById('selected-counter');
    const selectedCountText = document.getElementById('selected-count');
    const selectedSummary = document.getElementById('selected-vehicles-summary');
    const selectedList = document.getElementById('selected-vehicles-list');
    
    // Fungsi untuk memuat kendaraan berdasarkan tanggal
    function loadVehiclesByDate(startDate, endDate) {
        console.log('Loading vehicles for date range:', startDate, 'to', endDate);
        
        if (!startDate || !endDate) {
            console.log('Date range incomplete, skipping vehicle load');
            return;
        }
        
        // Tampilkan loading state
        if (containerKendaraan) {
            containerKendaraan.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-spinner fa-spin text-blue-500 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Memuat kendaraan tersedia...</h3>
                    <p class="text-gray-500">Mencari kendaraan yang tersedia pada ${startDate} hingga ${endDate}</p>
                </div>
            `;
        }
        
        // Update filter info
        if (filterInfo && activeFilterText) {
            filterInfo.classList.remove('hidden');
            activeFilterText.textContent = `Kendaraan tersedia pada ${startDate} hingga ${endDate}`;
        }
        
        // Reset filter buttons
        const filterButtons = document.querySelectorAll('.filter-jenis');
        filterButtons.forEach(btn => {
            btn.classList.remove('bg-blue-500', 'text-white');
            btn.classList.add('bg-gray-100', 'text-gray-700');
            btn.querySelector('i').classList.remove('text-white');
        });
        
        // Set "Semua" sebagai filter aktif
        const allFilterBtn = document.querySelector('.filter-jenis[data-jenis="all"]');
        if (allFilterBtn) {
            allFilterBtn.classList.remove('bg-gray-100', 'text-gray-700');
            allFilterBtn.classList.add('bg-blue-500', 'text-white');
            allFilterBtn.querySelector('i').classList.add('text-white');
        }
        
        // Clear selected vehicles
        selectedVehicles = [];
        updateSelectedVehicles();
        
        // Fetch kendaraan tersedia dari API
        fetch('{{ route("peminjaman.kendaraan.get-available-vehicles") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                tanggal_mulai: startDate,
                tanggal_selesai: endDate
            })
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Vehicles data received:', data);
            
            if (containerKendaraan) {
                if (data.success && data.kendaraan && data.kendaraan.length > 0) {
                    // Render kendaraan yang tersedia
                    containerKendaraan.innerHTML = '';
                    
                    data.kendaraan.forEach((item, index) => {
                        const vehicleCard = createVehicleCard(item, index);
                        containerKendaraan.appendChild(vehicleCard);
                    });
                    
                    console.log('Rendered', data.count, 'available vehicles');
                    
                    // Re-attach event listeners untuk checkbox dan filter
                    attachVehicleCheckboxListeners();
                    attachFilterListeners(); // PERUBAHAN: Panggil fungsi untuk filter
                    
                } else {
                    // Tampilkan pesan tidak ada kendaraan tersedia
                    containerKendaraan.innerHTML = `
                        <div class="col-span-full text-center py-12">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-car text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Kendaraan Tersedia</h3>
                            <p class="text-gray-500 mb-4">Tidak ada kendaraan yang tersedia pada periode tanggal yang dipilih (${startDate} - ${endDate}).</p>
                            <div class="text-sm text-gray-600">
                                <p><i class="fas fa-info-circle mr-2"></i>Kendaraan mungkin sedang dipinjam atau dalam perawatan.</p>
                                <p class="mt-1"><i class="fas fa-lightbulb mr-2"></i>Coba pilih periode tanggal yang berbeda.</p>
                            </div>
                        </div>
                    `;
                }
            }
        })
        .catch(error => {
            console.error('ERROR fetching available vehicles:', error);
            
            if (containerKendaraan) {
                containerKendaraan.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Gagal Memuat Kendaraan</h3>
                        <p class="text-gray-500">Terjadi kesalahan saat memuat data kendaraan. Silakan refresh halaman.</p>
                    </div>
                `;
            }
        });
    }
    
    // Fungsi untuk membuat card kendaraan
    function createVehicleCard(item, index) {
        const label = document.createElement('label');
        label.className = 'vehicle-card block cursor-pointer kendaraan-item';
        label.setAttribute('data-jenis', item.jenis);
        label.setAttribute('data-id', item.id);
        
        label.innerHTML = `
            <input type="checkbox" 
                   name="kendaraan_id[]" 
                   value="${item.id}" 
                   class="hidden kendaraan-checkbox" 
                   data-jenis="${item.jenis}"
                   data-nama="${item.nama_kendaraan}"
                   data-plat="${item.plat_nomor}"
                   data-status="${item.status}">
            <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-blue-400 hover:shadow-md transition-all duration-200 h-full flex flex-col">
                <!-- Vehicle Header -->
                <div class="flex items-start justify-between mb-4">
                    <!-- Vehicle Icon -->
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" 
                         style="background-color: ${item.status == 'tersedia' ? '#d1fae5' : '#fee2e2'}">
                        ${getVehicleIcon(item.jenis, item.status)}
                    </div>
                    
                    <!-- Status Badge -->
                    ${item.status == 'tersedia' 
                        ? `<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1.5"></i> Tersedia
                           </span>`
                        : `<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1.5"></i> ${item.status.charAt(0).toUpperCase() + item.status.slice(1)}
                           </span>`
                    }
                </div>
                
                <!-- Vehicle Info -->
                <div class="flex-grow">
                    <div class="mb-2">
                        <h4 class="font-bold text-gray-900 text-lg mb-1">${item.nama_kendaraan}</h4>
                        <div class="flex items-center text-gray-600 mb-2">
                            <i class="fas fa-tag text-xs mr-2"></i>
                            <span class="text-sm">${item.jenis}</span>
                        </div>
                    </div>
                    
                    <!-- Plat Nomor -->
                    <div class="mb-3">
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-credit-card text-sm mr-2"></i>
                            <span class="font-mono font-medium">${item.plat_nomor}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Select Indicator -->
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">
                            <i class="far fa-hand-pointer mr-1"></i>
                            Klik untuk memilih
                        </span>
                        <!-- Check indicator -->
                        <div class="w-5 h-5 border border-gray-300 rounded flex items-center justify-center checkbox-indicator">
                            <!-- Check icon akan muncul saat dicentang -->
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        return label;
    }
    
    // Helper function untuk mendapatkan ikon kendaraan
    function getVehicleIcon(jenis, status) {
        const colorClass = status == 'tersedia' ? 'text-green-600' : 'text-red-600';
        
        switch(jenis) {
            case 'Sedan':
                return `<i class="fas fa-car text-xl ${colorClass}"></i>`;
            case 'Sepeda Motor':
                return `<i class="fas fa-motorcycle text-xl ${colorClass}"></i>`;
            case 'Minibus':
            case 'Micro Bus':
                return `<i class="fas fa-bus text-xl ${colorClass}"></i>`;
            case 'Pickup':
                return `<i class="fas fa-truck-pickup text-xl ${colorClass}"></i>`;
            case 'Mobil Work Shop/Services':
                return `<i class="fas fa-tools text-xl ${colorClass}"></i>`;
            default:
                return `<i class="fas fa-car text-xl ${colorClass}"></i>`;
        }
    }
    
    // Fungsi untuk menambahkan event listener ke checkbox
    function attachVehicleCheckboxListeners() {
        document.querySelectorAll('.kendaraan-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                handleVehicleSelection(this);
            });
        });
        
        // Juga tambahkan event listener ke card
        document.querySelectorAll('.vehicle-card').forEach(card => {
            card.addEventListener('click', function(e) {
                // Jangan trigger jika klik tombol remove di summary
                if (e.target.closest('.remove-vehicle')) {
                    return;
                }
                const checkbox = this.querySelector('.kendaraan-checkbox');
                if (checkbox && !checkbox.disabled) {
                    checkbox.checked = !checkbox.checked;
                    handleVehicleSelection(checkbox);
                }
            });
        });
    }
    
    // PERUBAHAN: Fungsi untuk menambahkan event listener ke filter
    function attachFilterListeners() {
        const filterButtons = document.querySelectorAll('.filter-jenis');
        const kendaraanItems = document.querySelectorAll('.kendaraan-item');
        
        filterButtons.forEach(button => {
            // Hapus event listener lama jika ada
            button.replaceWith(button.cloneNode(true));
        });
        
        // Ambil element yang baru
        const newFilterButtons = document.querySelectorAll('.filter-jenis');
        
        newFilterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const jenis = this.getAttribute('data-jenis');
                console.log('Filter clicked:', jenis);
                
                // Update active button
                newFilterButtons.forEach(btn => {
                    btn.classList.remove('bg-blue-500', 'text-white', 'hover:bg-blue-100', 'hover:text-blue-700');
                    btn.classList.add('bg-gray-100', 'text-gray-700');
                    btn.querySelector('i').classList.remove('text-white');
                });
                
                this.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-blue-100', 'hover:text-blue-700');
                this.classList.add('bg-blue-500', 'text-white');
                this.querySelector('i').classList.add('text-white');
                
                // Filter kendaraan dengan animasi
                let visibleCount = 0;
                kendaraanItems.forEach(item => {
                    if (jenis === 'all' || item.getAttribute('data-jenis') === jenis) {
                        item.style.display = 'block';
                        visibleCount++;
                        
                        // Tambahkan animasi fade in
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
                
                console.log('Visible vehicles:', visibleCount);
                
                // Update filter info
                if (filterInfo && activeFilterText) {
                    filterInfo.classList.remove('hidden');
                    let filterText = '';
                    switch(jenis) {
                        case 'all':
                            filterText = 'Semua kendaraan';
                            break;
                        case 'Sedan':
                            filterText = 'Kendaraan sedan';
                            break;
                        case 'Sepeda Motor':
                            filterText = 'Sepeda motor';
                            break;
                        case 'Minibus':
                            filterText = 'Kendaraan minibus';
                            break;
                        case 'Micro Bus':
                            filterText = 'Micro bus';
                            break;
                        case 'Pickup':
                            filterText = 'Pickup/truk';
                            break;
                        case 'Mobil Work Shop/Services':
                            filterText = 'Kendaraan workshop';
                            break;
                        default:
                            filterText = jenis;
                    }
                    activeFilterText.textContent = filterText;
                }
                
                // Jika tidak ada kendaraan yang sesuai
                if (visibleCount === 0 && jenis !== 'all') {
                    const container = document.getElementById('container-kendaraan');
                    const noResults = document.createElement('div');
                    noResults.className = 'col-span-full text-center py-12';
                    noResults.innerHTML = `
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-search text-gray-400 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Kendaraan ${filterText} yang Tersedia</h3>
                        <p class="text-gray-500">Silakan pilih jenis kendaraan lain.</p>
                    `;
                    
                    // Hapus pesan sebelumnya jika ada
                    const existingMessage = container.querySelector('.no-results-message');
                    if (existingMessage) {
                        existingMessage.remove();
                    }
                    
                    noResults.classList.add('no-results-message');
                    container.appendChild(noResults);
                } else {
                    // Hapus pesan tidak ada hasil
                    const existingMessage = document.querySelector('.no-results-message');
                    if (existingMessage) {
                        existingMessage.remove();
                    }
                }
            });
        });
    }
    
    // Inisialisasi filter listeners untuk data awal
    attachFilterListeners();
    
    // Event listener untuk perubahan tanggal
    if (tanggalMulai && tanggalSelesai) {
        // Set min date untuk hari ini
        const today = new Date().toISOString().split('T')[0];
        tanggalMulai.min = today;
        tanggalSelesai.min = today;
        console.log('Min date set to:', today);
        
        tanggalMulai.addEventListener('change', function() {
            console.log('Tanggal Mulai changed to:', this.value);
            
            if (tanggalSelesai.value && this.value > tanggalSelesai.value) {
                tanggalSelesai.value = this.value;
            }
            
            tanggalSelesai.min = this.value;
            
            // Jika kedua tanggal sudah dipilih, load kendaraan
            if (this.value && tanggalSelesai.value) {
                clearTimeout(dateChangeTimeout);
                dateChangeTimeout = setTimeout(() => {
                    loadVehiclesByDate(this.value, tanggalSelesai.value);
                }, 500); // Debounce 500ms
            }
        });
        
        tanggalSelesai.addEventListener('change', function() {
            console.log('Tanggal Selesai changed to:', this.value);
            
            // Jika kedua tanggal sudah dipilih, load kendaraan
            if (tanggalMulai.value && this.value) {
                clearTimeout(dateChangeTimeout);
                dateChangeTimeout = setTimeout(() => {
                    loadVehiclesByDate(tanggalMulai.value, this.value);
                }, 500); // Debounce 500ms
            }
        });
    }
    


   // Update fungsi updateSelectedVehicles untuk memanggil updateSupirPerKendaraan
function updateSelectedVehicles() {
    const checkboxes = document.querySelectorAll('.kendaraan-checkbox:checked');
    if (selectedCountText) {
        selectedCountText.textContent = checkboxes.length;
    }
    
    if (checkboxes.length > 0) {
        if (selectedCounter) selectedCounter.classList.remove('hidden');
        if (selectedSummary) selectedSummary.classList.remove('hidden');
        
        // Update list kendaraan terpilih
        if (selectedList) {
            selectedList.innerHTML = '';
            checkboxes.forEach((checkbox, index) => {
                const vehicleName = checkbox.getAttribute('data-nama');
                const vehiclePlate = checkbox.getAttribute('data-plat');
                const vehicleJenis = checkbox.getAttribute('data-jenis');
                
                const item = document.createElement('div');
                item.className = 'flex items-center justify-between text-sm bg-white p-2 rounded';
                item.innerHTML = `
                    <div>
                        <span class="font-medium">${index + 1}. ${vehicleName}</span>
                        <div class="flex items-center text-gray-600 text-xs mt-1">
                            <span class="bg-gray-100 px-2 py-1 rounded mr-2">${vehicleJenis}</span>
                            <span class="font-mono">${vehiclePlate}</span>
                        </div>
                    </div>
                    <button type="button" class="text-red-500 hover:text-red-700 remove-vehicle" data-id="${checkbox.value}">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                selectedList.appendChild(item);
            });
            
            // Tambahkan event listener untuk tombol remove
            document.querySelectorAll('.remove-vehicle').forEach(button => {
                button.addEventListener('click', function() {
                    const vehicleId = this.getAttribute('data-id');
                    const checkbox = document.querySelector(`.kendaraan-checkbox[value="${vehicleId}"]`);
                    if (checkbox) {
                        checkbox.checked = false;
                        handleVehicleSelection(checkbox);
                    }
                });
            });
        }
        
    } else {
        if (selectedCounter) selectedCounter.classList.add('hidden');
        if (selectedSummary) selectedSummary.classList.add('hidden');
    }
}

    // Handle seleksi kendaraan
    function handleVehicleSelection(checkbox) {
        const card = checkbox.closest('.vehicle-card');
        const indicator = card.querySelector('.checkbox-indicator');
        
        if (checkbox.checked) {
            card.querySelector('div').classList.add('selected-vehicle');
            if (indicator) {
                indicator.innerHTML = '<i class="fas fa-check text-white text-xs"></i>';
                indicator.classList.remove('border-gray-300');
                indicator.classList.add('bg-blue-500', 'border-blue-500');
            }
            
            console.log('Kendaraan dipilih:', checkbox.value);
        } else {
            card.querySelector('div').classList.remove('selected-vehicle');
            if (indicator) {
                indicator.innerHTML = '';
                indicator.classList.remove('bg-blue-500', 'border-blue-500');
                indicator.classList.add('border-gray-300');
            }
            
            console.log('Kendaraan dibatalkan:', checkbox.value);
        }
        
        updateSelectedVehicles();
    }
    
    // Inisialisasi checkbox listeners untuk data awal
    attachVehicleCheckboxListeners();
    
    // Load pegawai berdasarkan unit kerja
    const unitKerjaSelect = document.getElementById('unit_kerja');
    const namaPegawaiSelect = document.getElementById('nama_pegawai');
    
    if (unitKerjaSelect && namaPegawaiSelect) {
        unitKerjaSelect.addEventListener('change', function() {
            const timkerId = this.value;
            console.log('Unit Kerja changed to:', timkerId);
            
            if (timkerId) {
                namaPegawaiSelect.disabled = false;
                
                // Reset select dengan style loading
                namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i>Memuat data pegawai...</option>';
                
                // Fetch data pegawai via AJAX
                const fetchUrl = `{{ route('peminjaman.kendaraan.get-pegawai') }}?id_timker=${timkerId}`;
                console.log('Fetching pegawai from:', fetchUrl);
                
                fetch(fetchUrl)
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Pegawai data received:', data);
                        namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500">Pilih Pegawai</option>';
                        if (data.length > 0) {
                            data.forEach(pegawai => {
                                const option = document.createElement('option');
                                option.value = pegawai.id_pegawai;
                                option.textContent = `${pegawai.nama_lengkap} - ${pegawai.nip}`;
                                option.className = 'text-gray-900';
                                namaPegawaiSelect.appendChild(option);
                            });
                            console.log('Added', data.length, 'pegawai options');
                        } else {
                            namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500"><i class="fas fa-users-slash mr-2"></i>Tidak ada pegawai di unit ini</option>';
                            console.warn('No pegawai found for this unit');
                        }
                    })
                    .catch(error => {
                        console.error('ERROR fetching pegawai:', error);
                        namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500"><i class="fas fa-exclamation-triangle mr-2"></i>Gagal memuat data. Coba lagi.</option>';
                    });
            } else {
                namaPegawaiSelect.disabled = true;
                namaPegawaiSelect.innerHTML = '<option value="" class="text-gray-500"><i class="fas fa-hand-point-up mr-2"></i>Pilih Unit Kerja terlebih dahulu</option>';
                console.log('Unit Kerja cleared');
            }
        });
    }
    
    // Form validation sebelum submit
    const form = document.getElementById('formPeminjaman');
    if (form) {
        console.log('Form found, attaching submit listener');
        
        form.addEventListener('submit', function(e) {
            console.log('=== FORM SUBMIT TRIGGERED ===');
            console.log('Form action:', this.action);
            console.log('Form method:', this.method);
            
            // Validasi: cek apakah ada kendaraan yang dipilih
            const selectedKendaraan = form.querySelectorAll('input[name="kendaraan_id[]"]:checked');
            console.log('Selected Kendaraan count:', selectedKendaraan.length);
            
            if (selectedKendaraan.length === 0) {
                e.preventDefault();
                console.error('ERROR: Minimal 1 kendaraan harus dipilih');
                alert('Silakan pilih minimal 1 kendaraan');
                return false;
            }
            
            const pegawaiSelected = form.querySelector('#nama_pegawai').value;
            console.log('Selected Pegawai:', pegawaiSelected);
            
            if (!pegawaiSelected) {
                e.preventDefault();
                console.error('ERROR: Pegawai belum dipilih');
                alert('Silakan pilih pegawai terlebih dahulu');
                return false;
            }
            
            const unitKerja = form.querySelector('#unit_kerja').value;
            console.log('Unit Kerja:', unitKerja);
            
            if (!unitKerja) {
                e.preventDefault();
                console.error('ERROR: Unit Kerja belum dipilih');
                alert('Silakan pilih unit kerja terlebih dahulu');
                return false;
            }
            
            const tanggalMulaiVal = form.querySelector('input[name="tanggal_mulai"]').value;
            const tanggalSelesaiVal = form.querySelector('input[name="tanggal_selesai"]').value;
            console.log('Tanggal Mulai:', tanggalMulaiVal);
            console.log('Tanggal Selesai:', tanggalSelesaiVal);
            
            if (!tanggalMulaiVal || !tanggalSelesaiVal) {
                e.preventDefault();
                console.error('ERROR: Tanggal belum lengkap');
                alert('Silakan isi tanggal mulai dan selesai');
                return false;
            }
            
            const keperluan = form.querySelector('textarea[name="keperluan"]').value;
            console.log('Keperluan:', keperluan);
            
            if (!keperluan || keperluan.trim() === '') {
                e.preventDefault();
                console.error('ERROR: Keperluan belum diisi');
                alert('Silakan isi keperluan peminjaman');
                return false;
            }
            
            console.log('=== VALIDATION PASSED - SUBMITTING FORM ===');
            
            // Tampilkan loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim...';
            
            console.log('Submit button disabled, form submitting...');
            
            return true;
        });
    } else {
        console.error('ERROR: Form not found!');
    }
    
    console.log('=== ALL EVENT LISTENERS ATTACHED ===');
});
</script>

<style>
/* CSS tambahan untuk multiple selection */
.checkbox-indicator {
    transition: all 0.2s ease;
    width: 20px;
    height: 20px;
    border: 2px solid #d1d5db;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.vehicle-card input:checked + div .checkbox-indicator {
    background-color: #3b82f6;
    border-color: #3b82f6;
}

.vehicle-card input:checked + div {
    border-color: #3b82f6;
    background-color: #eff6ff;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
    transform: translateY(-2px);
}

.vehicle-card input:checked + div .font-semibold {
    color: #1d4ed8;
}

.vehicle-card input:checked + div h4 {
    color: #1e40af;
}

.selected-vehicle {
    border-color: #3b82f6 !important;
    background-color: #eff6ff !important;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15) !important;
    transform: translateY(-2px);
}

/* Animasi untuk card */
.vehicle-card {
    transition: all 0.3s ease;
}

.vehicle-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Style untuk filter aktif */
.filter-jenis.bg-blue-500 {
    background-color: #3b82f6 !important;
    color: white !important;
}

.filter-jenis.bg-blue-500:hover {
    background-color: #2563eb !important;
}

.filter-jenis.bg-blue-500 i {
    color: white !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .grid-cols-3, .grid-cols-2 {
        grid-template-columns: 1fr;
    }
    
    #filter-container {
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: 8px;
    }
    
    #filter-container button {
        white-space: nowrap;
    }
}

@media (min-width: 769px) and (max-width: 1024px) {
    .grid-cols-3 {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Custom scrollbar untuk filter */
#filter-container::-webkit-scrollbar {
    height: 6px;
}

#filter-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

#filter-container::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

#filter-container::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}

/* Animasi untuk filter */
.filter-jenis {
    transition: all 0.2s ease;
}

/* Animasi untuk kendaraan item */
.kendaraan-item {
    transition: opacity 0.3s ease, transform 0.3s ease, display 0.3s ease;
}
</style>

@endsection