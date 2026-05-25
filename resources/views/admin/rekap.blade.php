@extends('layouts.admin2')

@section('title', 'Rekap Permintaan - Admin')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-angle-right text-gray-400"></i>
        <span class="ml-1 text-gray-700">Rekap Permintaan</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">
    <!-- Card Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Filter Periode Rekap</h2>
        
        <form action="{{ route('admin.rekap.preview') }}" method="GET" id="filterForm">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <!-- Dari Tanggal -->
                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Dari Tanggal <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-alt text-gray-400"></i>
                        </div>
                        <input type="date" 
                               name="tanggal_awal"
                               id="tanggal_awal"
                               value="{{ request('tanggal_awal') }}"
                               required
                               class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                    </div>
                </div>

                <!-- Sampai Tanggal -->
                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Sampai Tanggal <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-alt text-gray-400"></i>
                        </div>
                        <input type="date" 
                               name="tanggal_akhir"
                               id="tanggal_akhir"
                               value="{{ request('tanggal_akhir') }}"
                               required
                               class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                    </div>
                </div>

                <!-- Tombol Tampilkan -->
                <div class="md:col-span-3 flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-4 py-2.5 text-sm transition-all duration-200 flex items-center justify-center shadow-sm hover:shadow">
                        <i class="fas fa-search mr-2"></i>
                        Tampilkan Rekap
                    </button>
                </div>

                <!-- Tombol Clear -->
                <div class="md:col-span-3 flex items-end">
                    <button type="button" 
                            id="clearFilterBtn"
                            class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg px-4 py-2.5 text-sm transition-all duration-200 flex items-center justify-center shadow-sm hover:shadow">
                        <i class="fas fa-times mr-2"></i>
                        Clear Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Card Preview Rekap -->
    @if(isset($data) && count($data) > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="px-5 sm:px-6 py-4 border-b border-gray-200 bg-gray-50/50">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Preview Rekap Permintaan</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Periode: 
                        <span class="font-medium text-gray-800">
                            {{ \Carbon\Carbon::parse($tanggal_awal)->translatedFormat('d F Y') }} - 
                            {{ \Carbon\Carbon::parse($tanggal_akhir)->translatedFormat('d F Y') }}
                        </span>
                    </p>
                </div>
                
                <!-- Dropdown Export -->
                <div class="relative">
                    <button id="exportDropdownBtn"
                            class="bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg px-4 py-2.5 text-sm transition-all duration-200 flex items-center justify-center shadow-sm hover:shadow">
                        <i class="fas fa-file-export mr-2"></i>
                        Export Data
                        <i class="fas fa-chevron-down ml-2 text-xs"></i>
                    </button>

                    <div id="exportDropdown"
                         class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 z-50 overflow-hidden">
                        <!-- PDF -->
                        <a href="{{ route('admin.rekap.pdf', [
                                'tanggal_awal' => $tanggal_awal,
                                'tanggal_akhir' => $tanggal_akhir
                            ]) }}"
                           target="_blank"
                           class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-100 transition-colors duration-150">
                            <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                            Export PDF
                        </a>

                        <!-- Excel -->
                        <a href="{{ route('admin.rekap.excel', [
                                'tanggal_awal' => $tanggal_awal,
                                'tanggal_akhir' => $tanggal_akhir
                            ]) }}"
                           class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-150">
                            <i class="fas fa-file-excel text-green-500 mr-2"></i>
                            Export Excel
                        </a>
                    </div>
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
                            Kode Referensi
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Tanggal
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Pegawai
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Unit Kerja
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Status
                        </th>
                        <th class="px-5 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            Total Barang
                        </th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($data as $p)
                        @if(in_array($p->status, ['diinput', 'diterima']))
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-5 sm:px-6 py-3 text-sm text-gray-900 whitespace-nowrap">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-5 sm:px-6 py-3 text-sm font-medium text-gray-900 whitespace-nowrap">
                                {{ $p->kode_permintaan }}
                            </td>
                            <td class="px-5 sm:px-6 py-3 text-sm text-gray-700 whitespace-nowrap">
                                {{ $p->tanggal?->translatedFormat('d F Y') ?? '-' }}
                            </td>
                            <td class="px-5 sm:px-6 py-3 text-sm text-gray-700">
                                {{ $p->pegawai->nama_lengkap }}
                            </td>
                            <td class="px-5 sm:px-6 py-3 text-sm text-gray-700">
                                {{ $p->pegawai->TimKerja->nama_timker }}
                            </td>
                            <td class="px-5 sm:px-6 py-3 text-sm whitespace-nowrap">
                                @if($p->status === 'diinput')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>
                                        Diinput
                                    </span>
                                @elseif($p->status === 'diterima')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i>
                                        Diterima
                                    </span>
                                @elseif($p->status === 'ditolak')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times mr-1"></i>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 sm:px-6 py-3 text-sm font-medium text-gray-900 whitespace-nowrap">
                                {{ $p->total_barang }}
                            </td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Tabel -->
        <div class="px-5 sm:px-6 py-4 border-t border-gray-200 bg-gray-50/30">
            <div class="text-sm text-gray-600">
                Menampilkan <span class="font-medium text-gray-900">{{ count($data) }}</span> permintaan
                @if(isset($tanggal_awal) && isset($tanggal_akhir))
                    dari periode <span class="font-medium text-gray-900">
                        {{ \Carbon\Carbon::parse($tanggal_awal)->translatedFormat('d/m/Y') }}
                    </span> - <span class="font-medium text-gray-900">
                        {{ \Carbon\Carbon::parse($tanggal_akhir)->translatedFormat('d/m/Y') }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    @elseif(isset($data) && count($data) === 0)
        <!-- Tampilan kosong -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <div class="mx-auto w-16 h-16 bg-yellow-50 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-clipboard-list text-yellow-400 text-2xl"></i>
            </div>
            <h4 class="text-lg font-medium text-gray-900 mb-2">Tidak ada data rekap</h4>
            <p class="text-gray-500 mb-4">
                @if(isset($tanggal_awal) && isset($tanggal_akhir))
                    Tidak ditemukan data permintaan pada periode yang dipilih.
                @else
                    Silakan pilih periode terlebih dahulu untuk melihat rekap.
                @endif
            </p>
            @if(isset($tanggal_awal) && isset($tanggal_akhir))
                <p class="text-sm text-gray-400">
                    Periode: {{ \Carbon\Carbon::parse($tanggal_awal)->translatedFormat('d F Y') }} - 
                    {{ \Carbon\Carbon::parse($tanggal_akhir)->translatedFormat('d F Y') }}
                </p>
            @endif
        </div>
    @else
        <!-- Tampilan awal (belum filter) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <div class="mx-auto w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-chart-bar text-blue-400 text-2xl"></i>
            </div>
            <h4 class="text-lg font-medium text-gray-900 mb-2">Rekap Permintaan Barang</h4>
            <p class="text-gray-500">
                Pilih periode tanggal di atas untuk melihat rekap permintaan barang.
            </p>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Export Dropdown Logic
    const exportBtn = document.getElementById('exportDropdownBtn');
    const exportDropdown = document.getElementById('exportDropdown');
    
    if (exportBtn && exportDropdown) {
        exportBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            exportDropdown.classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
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

    // Clear Filter Logic
    const clearFilterBtn = document.getElementById('clearFilterBtn');
    const filterForm = document.getElementById('filterForm');
    const tanggalAwalInput = document.getElementById('tanggal_awal');
    const tanggalAkhirInput = document.getElementById('tanggal_akhir');

    if (clearFilterBtn && filterForm) {
        clearFilterBtn.addEventListener('click', function() {
            // Reset form values
            if (tanggalAwalInput) tanggalAwalInput.value = '';
            if (tanggalAkhirInput) tanggalAkhirInput.value = '';
            
            // Reset form to current page (remove query parameters)
            window.location.href = "{{ route('admin.rekap.index') }}";
        });
    }
});
</script>

@endsection