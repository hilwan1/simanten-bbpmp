@extends('layouts.admin2')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan Sistem Manajemen BMN')

@section('main-content')

<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6 lg:mb-8">
    <!-- Total Barang -->
    <div class="bg-white rounded-xl p-4 lg:p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <p class="text-sm text-gray-500 mb-1">Total Barang</p>
                <h3 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">{{ $countBarang }}</h3>
                <div class="flex items-center">
                    <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded-full">
                        <i class="fas fa-chart-line mr-1"></i> Semua barang
                    </span>
                </div>
            </div>
            <div class="w-14 h-14 lg:w-16 lg:h-16 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl flex items-center justify-center ml-4 shadow-inner">
                <i class="fas fa-boxes text-2xl lg:text-3xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <!-- Total Kendaraan -->
    <div class="bg-white rounded-xl p-4 lg:p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <p class="text-sm text-gray-500 mb-1">Total Kendaraan</p>
                <h3 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">{{ $countKendaraan ?? 0 }}</h3>
                <div class="flex items-center">
                    <span class="text-xs text-red-600 bg-red-50 px-2 py-1 rounded-full">
                        <i class="fas fa-car mr-1"></i> 
                        @if(isset($countKendaraan) && $countKendaraan > 0)
                            {{ $countKendaraan }} unit
                        @else
                            Belum ada data
                        @endif
                    </span>
                </div>
            </div>
            <div class="w-14 h-14 lg:w-16 lg:h-16 bg-gradient-to-br from-red-50 to-red-100 rounded-xl flex items-center justify-center ml-4 shadow-inner">
                <i class="fas fa-car text-2xl lg:text-3xl text-red-600"></i>
            </div>
        </div>
    </div>

    <!-- Permintaan Pending -->
    <div class="bg-white rounded-xl p-4 lg:p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <p class="text-sm text-gray-500 mb-1">Permintaan Pending</p>
                <h3 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">{{ $countPermintaan }}</h3>
                <div class="flex items-center">
                    <span class="text-xs text-amber-600 bg-amber-50 px-2 py-1 rounded-full">
                        <i class="fas fa-clock mr-1"></i> Perlu diproses
                    </span>
                </div>
            </div>
            <div class="w-14 h-14 lg:w-16 lg:h-16 bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl flex items-center justify-center ml-4 shadow-inner">
                <i class="fas fa-hourglass-half text-2xl lg:text-3xl text-amber-600"></i>
            </div>
        </div>
    </div>

    <!-- Permintaan Selesai -->
    <div class="bg-white rounded-xl p-4 lg:p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <p class="text-sm text-gray-500 mb-1">Permintaan Selesai</p>
                <h3 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">{{ $countSelesai }}</h3>
                <div class="flex items-center">
                    <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full">
                        <i class="fas fa-handshake mr-1"></i> Telah diproses
                    </span>
                </div>
            </div>
            <div class="w-14 h-14 lg:w-16 lg:h-16 bg-gradient-to-br from-green-50 to-green-100 rounded-xl flex items-center justify-center ml-4 shadow-inner">
                <i class="fas fa-handshake text-2xl lg:text-3xl text-green-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    
<!-- Chart 1: Statistik Permintaan yang Telah Diproses -->
<div class="bg-white shadow-sm rounded-xl p-4 lg:p-6 border border-gray-200">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold text-gray-800 flex items-center">
            <i class="fas fa-chart-bar text-blue-600 mr-3"></i>
            Statistik Permintaan yang Telah Diproses
        </h3>
        <select id="tahunSelect" class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="{{ $chartData['tahun_sekarang'] }}" {{ $chartData['tahun_sekarang'] == date('Y') ? 'selected' : '' }}>
                Tahun {{ $chartData['tahun_sekarang'] }}
            </option>
            @if($chartData['tahun_kemarin'] != null)
            <option value="{{ $chartData['tahun_kemarin'] }}" {{ $chartData['tahun_kemarin'] == date('Y') - 1 ? 'selected' : '' }}>
                Tahun {{ $chartData['tahun_kemarin'] }}
            </option>
            @endif
            @if(2026 >= $chartData['tahun_sekarang'])
            <option value="2026" {{ 2026 == date('Y') ? 'selected' : '' }}>
                Tahun 2026
            </option>
            @endif
        </select>
    </div>
    <div class="h-[300px]">
        <canvas id="permintaanChart"></canvas>
    </div>
    <div class="mt-3 text-sm text-gray-500 flex items-center">
        <i class="fas fa-info-circle mr-2"></i>
        Menampilkan permintaan dengan status: Diterima, Ditolak, dan Diinput
    </div>
</div>

   <!-- Chart 2: Kategori Barang -->
<div class="bg-white shadow-sm rounded-xl p-4 lg:p-6 border border-gray-200">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold text-gray-800 flex items-center">
            <i class="fas fa-chart-pie text-green-600 mr-3"></i>
            Distribusi Kategori Barang
        </h3>
        @if($kategoriWithPercentage->sum('jumlah') > 0)
            <span class="text-sm text-gray-600">
                Total: {{ $kategoriWithPercentage->sum('jumlah') }} barang
            </span>
        @endif
    </div>
    
    @if($kategoriWithPercentage->sum('jumlah') > 0)
        <div class="h-[300px]">
            <canvas id="categoryChart"></canvas>
        </div>
    @else
        <div class="h-[300px] flex flex-col items-center justify-center text-gray-400">
            <i class="fas fa-chart-pie text-6xl mb-4"></i>
            <p class="text-lg">Belum ada data kategori</p>
            <p class="text-sm mt-1">Tambahkan barang untuk melihat distribusi</p>
        </div>
    @endif
</div>

</div>

<!-- Recent Activities & Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Recent Activities -->
<div class="lg:col-span-2 bg-white shadow-sm rounded-xl p-4 lg:p-6 border border-gray-200">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-gray-800 flex items-center">
            <i class="fas fa-history text-purple-600 mr-3"></i>
            Aktivitas Terbaru
        </h3>
        <a href="{{ route('admin.riwayat.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center">
            Lihat Semua <i class="fas fa-arrow-right ml-1 text-xs"></i>
        </a>
    </div>
    
    <div class="space-y-4">
        @forelse($aktifitasTerbaru as $aktivitas)
            <div class="flex items-start space-x-4 p-3 hover:bg-gray-50 rounded-lg transition-colors duration-200">
                <div class="w-10 h-10 {{ $aktivitas['bgColor'] }} rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $aktivitas['icon'] }} {{ $aktivitas['iconClass'] }}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ $aktivitas['judul'] }}</p>
                    <p class="text-xs text-gray-600 mt-0.5">{{ $aktivitas['deskripsi'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $aktivitas['waktu'] }}</p>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-gray-400">
                <i class="fas fa-history text-4xl mb-3"></i>
                <p>Belum ada aktivitas terbaru</p>
            </div>
        @endforelse
    </div>
</div>

    <!-- Quick Actions -->
<div class="bg-white shadow-sm rounded-xl p-4 lg:p-6 border border-gray-200">
    <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
        <i class="fas fa-bolt text-yellow-500 mr-3"></i>
        Aksi Cepat
    </h3>
    
    <div class="space-y-3">

        <!-- Proses Permintaan -->
        <a href="{{ route('admin.permintaan.index') }}"
           class="block w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-3 rounded-lg transition-all duration-300 font-medium flex items-center justify-between group">
            <span class="flex items-center">
                <i class="fas fa-clipboard-check mr-3"></i>
                Proses Permintaan
            </span>
            @if($countPermintaan > 0)
                <span class="bg-white text-purple-600 text-xs px-2 py-1 rounded-full font-bold min-w-6 h-6 flex items-center justify-center">
                    {{ $countPermintaan }}
                </span>
            @else
                <i class="fas fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            @endif
        </a>

        <!-- Export Laporan -->
        <a href="{{ route('admin.rekap.index') }}"
           class="block w-full bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg transition-all duration-300 font-medium flex items-center justify-between group">
            <span class="flex items-center">
                <i class="fas fa-file-export mr-3"></i>
                Export Laporan
            </span>
            <i class="fas fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
        </a>

        <!-- Cari Barang -->
        <a href="{{ route('admin.barang.daftarbarang') }}"
           class="block w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-3 rounded-lg transition-all duration-300 font-medium flex items-center justify-between group">
            <span class="flex items-center">
                <i class="fas fa-search mr-3"></i>
                Cari Barang
            </span>
            <span class="bg-white text-orange-600 text-xs px-2 py-1 rounded-full font-bold min-w-6 h-6 flex items-center justify-center">
                {{ $countBarang }}
            </span>
        </a>

    </div>
</div>

</div>

@endsection

@section('chart-script')
<script>
// Chart 1: Statistik Permintaan yang Telah Diproses
document.addEventListener('DOMContentLoaded', function() {
    // Data dari controller
    const chartData = {
        labels: @json($chartData['labels']),
        tahunIni: @json($chartData['tahun_ini']),
        tahunLalu: @json($chartData['tahun_lalu']),
        tahunSekarang: @json($chartData['tahun_sekarang']),
        tahunKemarin: @json($chartData['tahun_kemarin']),
        // Tambahkan data untuk tahun 2026
        tahun2026: @json($chartData['tahun_2026'] ?? array_fill(0, 12, 0)) // Default array kosong jika belum ada data
    };
    
    // Inisialisasi chart
    const ctx = document.getElementById('permintaanChart').getContext('2d');
    let currentChart = null;
    
    function initChart(tahun) {
        // Hapus chart sebelumnya jika ada
        if (currentChart) {
            currentChart.destroy();
        }
        
        // Tentukan dataset berdasarkan tahun yang dipilih
        let dataset = [];
        let labelTahun = '';
        let backgroundColor = '';
        let borderColor = '';
        
        if (tahun == chartData.tahunSekarang) {
            dataset = [{
                label: 'Permintaan Diproses',
                data: chartData.tahunIni,
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1,
                borderRadius: 4,
                tension: 0.3
            }];
            labelTahun = chartData.tahunSekarang;
        } else if (tahun == chartData.tahunKemarin) {
            dataset = [{
                label: 'Permintaan Diproses',
                data: chartData.tahunLalu,
                backgroundColor: 'rgba(34, 197, 94, 0.8)',
                borderColor: 'rgba(34, 197, 94, 1)',
                borderWidth: 1,
                borderRadius: 4,
                tension: 0.3
            }];
            labelTahun = chartData.tahunKemarin;
        } else if (tahun == "2026") {
            dataset = [{
                label: 'Permintaan Diproses',
                data: chartData.tahun2026,
                backgroundColor: 'rgba(168, 85, 247, 0.8)', // Warna ungu untuk 2026
                borderColor: 'rgba(168, 85, 247, 1)',
                borderWidth: 1,
                borderRadius: 4,
                tension: 0.3
            }];
            labelTahun = "2026";
        }
        
        // Buat chart baru
        currentChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: dataset
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        },
                        ticks: {
                            precision: 0,
                            padding: 10,
                            callback: function(value) {
                                if (Number.isInteger(value)) {
                                    return value;
                                }
                            }
                        },
                        title: {
                            display: true,
                            text: 'Jumlah Permintaan'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            padding: 10
                        },
                        title: {
                            display: true,
                            text: 'Bulan'
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.y} permintaan`;
                            },
                            title: function(tooltipItems) {
                                return `Bulan: ${tooltipItems[0].label} ${labelTahun}`;
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Inisialisasi chart pertama dengan tahun sekarang
    initChart(chartData.tahunSekarang);
    
    // Event listener untuk select tahun
    document.getElementById('tahunSelect').addEventListener('change', function() {
        initChart(this.value);
    });
    
   // Chart 2: Kategori Barang (Data dari Controller)
const categoryCtx = document.getElementById('categoryChart');
if (categoryCtx) {
    // Data dari controller
    const kategoriLabels = @json($kategoriWithPercentage->pluck('nama'));
    const kategoriData = @json($kategoriWithPercentage->pluck('jumlah'));
    const kategoriPercentages = @json($kategoriWithPercentage->pluck('percentage'));
    
    // Warna yang dinamis
    const dynamicColors = [
        'rgba(59, 130, 246, 0.8)',   // Blue
        'rgba(34, 197, 94, 0.8)',    // Green
        'rgba(249, 115, 22, 0.8)',   // Orange
        'rgba(168, 85, 247, 0.8)',   // Purple
        'rgba(239, 68, 68, 0.8)',    // Red
        'rgba(234, 179, 8, 0.8)',    // Yellow
        'rgba(6, 182, 212, 0.8)',    // Cyan
        'rgba(251, 191, 36, 0.8)',   // Amber
        'rgba(244, 114, 182, 0.8)',  // Pink
        'rgba(156, 163, 175, 0.8)'   // Gray
    ];
    
    const borderColors = [
        'rgba(59, 130, 246, 1)',
        'rgba(34, 197, 94, 1)',
        'rgba(249, 115, 22, 1)',
        'rgba(168, 85, 247, 1)',
        'rgba(239, 68, 68, 1)',
        'rgba(234, 179, 8, 1)',
        'rgba(6, 182, 212, 1)',
        'rgba(251, 191, 36, 1)',
        'rgba(244, 114, 182, 1)',
        'rgba(156, 163, 175, 1)'
    ];
    
    const categoryChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: kategoriLabels,
            datasets: [{
                data: kategoriData,
                backgroundColor: dynamicColors.slice(0, kategoriLabels.length),
                borderColor: borderColors.slice(0, kategoriLabels.length),
                borderWidth: 2,
                spacing: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        padding: 15,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: {
                            size: 11
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const index = context.dataIndex;
                            const jumlah = kategoriData[index];
                            const persen = kategoriPercentages[index];
                            return `${context.label}: ${jumlah} barang (${persen}%)`;
                        }
                    }
                }
            }
        }
    });
}
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (currentChart) {
            currentChart.resize();
        }
    });
});
</script>
@endsection