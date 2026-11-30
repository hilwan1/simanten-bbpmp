@php
    $isAvailable = ($item['status'] ?? '') === 'tersedia';
    $iconClass = match($item['jenis'] ?? '') {
        'Sepeda Motor' => 'fa-motorcycle',
        'Minibus', 'Micro Bus' => 'fa-bus',
        'Pickup' => 'fa-truck-pickup',
        'Mobil Work Shop/Services' => 'fa-tools',
        default => 'fa-car',
    };
@endphp

<label class="vehicle-card block cursor-pointer kendaraan-item" data-jenis="{{ $item['jenis'] }}">
    <input type="checkbox"
           name="kendaraan_id[]"
           value="{{ $item['id'] }}"
           class="hidden kendaraan-checkbox"
           data-jenis="{{ $item['jenis'] }}"
           data-nama="{{ $item['nama_kendaraan'] }}"
           data-plat="{{ $item['plat_nomor'] }}">
    <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-blue-400 hover:shadow-md transition-all duration-200 h-full flex flex-col">
        <div class="flex items-start justify-between mb-4">
            <div class="w-12 h-12 rounded-lg flex items-center justify-center"
                 style="background-color: {{ $isAvailable ? '#d1fae5' : '#fee2e2' }}">
                <i class="fas {{ $iconClass }} text-xl {{ $isAvailable ? 'text-green-600' : 'text-red-600' }}"></i>
            </div>

            @if($isAvailable)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <i class="fas fa-check-circle mr-1.5"></i> Tersedia
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    <i class="fas fa-times-circle mr-1.5"></i> {{ ucfirst($item['status']) }}
                </span>
            @endif
        </div>

        <div class="flex-grow">
            <div class="mb-2">
                <h4 class="font-bold text-gray-900 text-lg mb-1">{{ $item['nama_kendaraan'] }}</h4>
                <div class="flex items-center text-gray-600 mb-2">
                    <i class="fas fa-tag text-xs mr-2"></i>
                    <span class="text-sm">{{ $item['jenis'] }}</span>
                </div>
            </div>

            <div class="mb-3">
                <div class="flex items-center text-gray-700">
                    <i class="fas fa-credit-card text-sm mr-2"></i>
                    <span class="font-mono font-medium">{{ $item['plat_nomor'] }}</span>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">
                    <i class="far fa-hand-pointer mr-1"></i>
                    Klik untuk memilih
                </span>
                <div class="w-5 h-5 border border-gray-300 rounded flex items-center justify-center checkbox-indicator"></div>
            </div>
        </div>
    </div>
</label>
