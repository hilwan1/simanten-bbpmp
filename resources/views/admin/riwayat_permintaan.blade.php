@extends('layouts.admin2')

@section('title', 'Riwayat Permintaan - Admin')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-angle-right text-gray-400"></i>
        <span class="ml-1 text-gray-700">Riwayat Permintaan</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">

    <!-- Card Filter -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Filter Riwayat</h3>
        </div>
        
        <div class="p-6">
            <form action="{{ route('admin.riwayat.index') }}" method="GET" id="filterForm">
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
                               placeholder="Cari kode, nama pegawai..."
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
                            {{ $riwayat->total() }} data ditemukan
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
                <h3 class="text-lg font-semibold text-gray-900">Daftar Riwayat Permintaan (Diterima & Ditolak)</h3>
                <div class="text-sm text-gray-600">
                    @if($riwayat->total() > 0)
                        Menampilkan {{ $riwayat->firstItem() }} - {{ $riwayat->lastItem() }} dari {{ $riwayat->total() }} riwayat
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pegawai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($riwayat as $p)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $p->kode_permintaan }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $p->pegawai->nama_lengkap ?? 'Tidak ada' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $status_class = $p->status === 'diterima'
                                    ? 'bg-green-100 text-green-800'
                                    : 'bg-red-100 text-red-800';

                                $display_status = $dokumen_status[$p->kode_permintaan] ?? $p->status;
                                $doc_class = $display_status === 'diinput'
                                    ? 'bg-blue-100 text-blue-800 font-semibold'
                                    : $status_class;
                            @endphp

                            <span class="px-3 py-1 text-xs font-medium rounded-full {{ $doc_class }}">
                                {{ ucfirst($display_status) }}
                            </span>
                        </td>
     <td class="px-6 py-4 whitespace-nowrap">
    <div class="flex items-center gap-2">
        {{-- Tombol Detail --}}
        <button 
            class="detail-btn px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg transition-colors duration-200 flex items-center gap-1.5"
            title="Detail Permintaan"
            data-json='@json($p->load(["detail.barang", "pegawai"]))'
        >
            <i class="fas fa-eye text-sm"></i>
            <span class="text-xs font-medium">Detail</span>
        </button>

        {{-- Tombol Input Dokumen --}}
        @if ($p->status === 'diterima' && !array_key_exists($p->kode_permintaan, $dokumen_status))
        <button 
            class="dokumen-btn px-3 py-1.5 bg-purple-50 text-purple-700 hover:bg-purple-100 rounded-lg transition-colors duration-200 flex items-center gap-1.5"
            title="Input Nomor Dokumen"
            data-kode="{{ $p->kode_permintaan }}"
        >
            <i class="fas fa-file-invoice text-sm"></i>
            <span class="text-xs font-medium">Input</span>
        </button>
        @endif
        
        {{-- Tombol Print --}}
        @if ($p->status === 'diinput' && isset($dokumen_status[$p->kode_permintaan]))
            <a href="{{ route('admin.permintaan.print', $p->kode_permintaan) }}"
                class="px-3 py-1.5 bg-green-50 text-green-700 hover:bg-green-100 rounded-lg transition-colors duration-200 flex items-center gap-1.5"
                title="Print Dokumen"
                target="_blank">
                <i class="fas fa-print text-sm"></i>
                <span class="text-xs font-medium">Print</span>
            </a>
        @endif
    </div>
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer dengan pagination -->
        @if($riwayat->total() > 0)
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Halaman {{ $riwayat->currentPage() }} dari {{ $riwayat->lastPage() }}
                    </div>
                    
                    <div class="flex space-x-2">
                        {{-- Tombol Previous --}}
                        <a
                            href="{{ $riwayat->previousPageUrl() ?? '#' }}"
                            class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 transition-colors duration-200
                                {{ $riwayat->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}"
                        >
                            <i class="fas fa-chevron-left"></i>
                        </a>

                        {{-- Pagination Numbers --}}
                        @php
                            $current = $riwayat->currentPage();
                            $last = $riwayat->lastPage();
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
                                    href="{{ $riwayat->url($i) }}"
                                    class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 transition-colors duration-200"
                                >
                                    {{ $i }}
                                </a>
                            @endif
                        @endfor

                        {{-- Tombol Next --}}
                        <a
                            href="{{ $riwayat->nextPageUrl() ?? '#' }}"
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
                    <i class="fas fa-history text-gray-400 text-2xl"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2">Belum ada riwayat permintaan</h4>
                <p class="text-gray-500">
                    @if(request()->hasAny(['start_date', 'end_date', 'search']))
                        Tidak ada data yang sesuai dengan filter yang diterapkan
                    @else
                        Riwayat permintaan akan muncul di sini setelah diproses
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

{{-- MODAL DETAIL PERMINTAAN --}}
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
                            <i class="fas fa-info-circle mr-1"></i> Status
                        </p>
                        <div id="viewStatus" class="font-semibold text-gray-900"></div>
                    </div>
                </div>

                <!-- Keterangan -->
                <div class="mb-6">
                    <p class="text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sticky-note mr-1"></i> Keterangan
                    </p>
                    <div id="viewKeterangan" class="text-gray-700 bg-gray-50 p-4 rounded-lg border border-gray-200">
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

            <!-- FOOTER MODAL -->
            <div class="flex justify-end pt-6 border-t border-gray-200">
                <button onclick="closeModal()" 
                        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2.5 rounded-lg transition-colors duration-200 flex items-center gap-2 text-sm">
                    <i class="fas fa-times"></i>
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL INPUT DOKUMEN --}}
<div id="modalDokumen" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 backdrop-blur-sm" onclick="closeDokumenModal()"></div>

        <!-- Modal panel -->
        <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            <!-- Header -->
            <div class="flex items-center mb-6 pb-4 border-b">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-file-invoice text-purple-600"></i>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-gray-900">Input Nomor Dokumen</h3>
                    <p class="text-sm text-gray-500 mt-1">Untuk permintaan yang sudah disetujui</p>
                </div>
            </div>
            
            <form id="formSimpanDokumen">
                @csrf
                <input type="hidden" id="dokumenKodePermintaan" name="kode_permintaan">
                <input type="hidden" id="dokumenIdPegawai" name="id_pegawai">
                
                
                <!-- Input Nomor Dokumen -->
                <div class="mb-6">
                    <label for="nomor_dokumen" class="block text-sm font-medium text-gray-700 mb-2">
                        Nomor Dokumen
                    </label>
                    <input type="text" 
                           id="nomor_dokumen" 
                           name="nomor_dokumen" 
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Masukkan nomor dokumen"
                           required>
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Pastikan nomor dokumen sesuai dengan dokumen fisik
                    </p>
                </div>
                
                <!-- Footer buttons -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="button" 
                            onclick="closeDokumenModal()" 
                            class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2.5 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition-colors duration-200 flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        Simpan Dokumen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const modalDetail = document.getElementById('modalDetail');
    const modalDokumen = document.getElementById('modalDokumen');

    function closeModal() {
        modalDetail.classList.add('hidden');
    }

    function closeDokumenModal() {
        modalDokumen.classList.add('hidden');
        document.getElementById('formSimpanDokumen').reset();
    }

    // ---- FILTER FUNCTIONS ----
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

    // ---- TOMBOL DETAIL ----
document.querySelectorAll('.detail-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const data = JSON.parse(this.dataset.json);

        document.getElementById('viewKode').innerText = data.kode_permintaan;
        document.getElementById('viewTanggal').innerText = data.tanggal;
        document.getElementById('viewPegawai').innerText = data.pegawai?.nama_lengkap ?? '-';
        document.getElementById('viewKeterangan').innerText = data.keterangan ?? '-';
        
        // Tampilkan status dengan styling yang lebih baik
        const status = data.status;
        let statusText = '';
        let statusClass = '';
        let bgClass = '';
        
        if (status === 'diterima') {
            statusText = 'Diterima';
            statusClass = 'text-green-600';
            bgClass = 'bg-green-100';
        } else if (status === 'ditolak') {
            statusText = 'Ditolak';
            statusClass = 'text-red-600';
            bgClass = 'bg-red-100';
        } else {
            statusText = 'Diproses';
            statusClass = 'text-yellow-600';
            bgClass = 'bg-yellow-100';
        }
        
        document.getElementById('viewStatus').innerHTML = `
            <span class="px-3 py-1.5 text-sm font-medium rounded-full ${bgClass} ${statusClass} inline-flex items-center gap-1">
                <i class="fas fa-${status === 'diterima' ? 'check-circle' : status === 'ditolak' ? 'times-circle' : 'clock'}"></i>
                ${statusText}
            </span>
        `;

        let tableHTML = `
            <div class="bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Barang
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Diminta
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Stok Tersedia
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
        `;

        data.detail.forEach(d => {
            tableHTML += `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${d.barang.nama_barang}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        ${d.jumlah}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${d.barang.stock}
                    </td>
                </tr>
            `;
        });

        tableHTML += `
                    </tbody>
                </table>
            </div>
        `;

        document.getElementById('viewBarang').innerHTML = tableHTML;
        modalDetail.classList.remove('hidden');
    });
});

   // ---- INPUT DOKUMEN ----
document.querySelectorAll('.dokumen-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const kodePermintaan = this.dataset.kode;
        
        // Cari id_pegawai dari baris tabel
        const row = this.closest('tr');
        // Asumsi id_pegawai ada di data-attribute atau bisa diambil dari data-json
        const idPegawai = this.dataset.idPegawai || row.querySelector('.id-pegawai')?.value;
        
        document.getElementById('dokumenKodePermintaan').value = kodePermintaan;
        document.getElementById('dokumenIdPegawai').value = idPegawai;
        
        modalDokumen.classList.remove('hidden');
    });
});

    document.getElementById('formSimpanDokumen').addEventListener('submit', function(e) {
        e.preventDefault();

        let fd = new FormData();
        fd.append('kode_permintaan', document.getElementById('dokumenKodePermintaan').value);
        fd.append('nomor_dokumen', Number(document.getElementById('nomor_dokumen').value));

        // Tampilkan loading
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        submitBtn.disabled = true;

        fetch("{{ route('admin.riwayat.simpanDokumen') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: fd
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(res => {
            // Kembalikan tombol ke keadaan semula
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;

            if (res.status === 200) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.body.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                
                closeDokumenModal();
                setTimeout(() => location.reload(), 1600);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: res.body.message || 'Terjadi kesalahan'
                });
            }
        })
        .catch(err => {
            // Kembalikan tombol ke keadaan semula
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan Jaringan',
                text: 'Gagal menyimpan nomor dokumen. Periksa koneksi internet Anda.'
            });
        });
    });
</script>
@endpush

<style>
/* Animasi untuk modal */


/* Style untuk badge status */
.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
</style>
@endsection