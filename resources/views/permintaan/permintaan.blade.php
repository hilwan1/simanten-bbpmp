@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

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
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Form Permintaan</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <a href="{{ route('permintaan.riwayat') }}"
               class="block bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-archive text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Riwayat Permintaan</h3>
                </div>
            </a>

            <a href="{{ route('barang.daftar') }}"
               class="block bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-folder text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Barang</h3>
                </div>
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Form Permintaan Barang</h2>
                <p class="text-red-600 text-sm">Isi sesuai data permintaan</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="unit-kerja">Unit Kerja</label>
                    <select
                        id="unit-kerja"
                        name="unit_kerja"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        required>
                        <option value="">Pilih Unit Kerja</option>
                        @foreach($timKerja as $tim)
                        <option value="{{ $tim->id_timker }}"
                                {{ $selectedTimKerja == $tim->id_timker ? 'selected' : '' }}>
                            {{ $tim->nama_timker }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="nama-pegawai">Nama Pegawai</label>
                    <select
                        id="nama-pegawai"
                        name="nama_pegawai"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        required
                        {{ !$selectedTimKerja ? 'disabled' : '' }}>
                        <option value="">Pilih Pegawai</option>
                        @foreach($pegawai as $p)
                        <option value="{{ $p->id_pegawai }}"
                                data-nama="{{ $p->nama_lengkap }}"
                                data-nip="{{ $p->nip }}"
                                data-email="{{ $p->email }}"
                                data-no_hp="{{ $p->no_hp }}"
                                {{ $selectedPegawai == $p->id_pegawai ? 'selected' : '' }}>
                            {{ $p->nama_lengkap }} - {{ $p->nip }}
                        </option>
                        @endforeach
                    </select>
                    <input type="hidden" id="id_pegawai" name="id_pegawai" value="{{ $selectedPegawai }}">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="nip-pemohon">NIP</label>
                    <input
                        type="text"
                        id="nip-pemohon"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        readonly>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="email-pemohon">Email</label>
                    <input
                        type="email"
                        id="email-pemohon"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        readonly>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="nohp-pemohon">No HP</label>
                    <input
                        type="text"
                        id="nohp-pemohon"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        readonly>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="tanggal-permintaan">Tanggal Permintaan</label>
                    <input
                        type="date"
                        id="tanggal-permintaan"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        min="{{ date('Y-m-d') }}"
                        required>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Pilih Barang</h3>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="kategori-barang">Kategori Barang</label>
                    <select id="kategori-barang" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        <option value="">Pilih Kategori Barang</option>
                        @foreach($kategori as $kat)
                        <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="search-barang">Cari Barang</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input
                            type="text"
                            id="search-barang"
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                            placeholder="Ketik nama barang atau kode..."
                            disabled>
                        <div id="search-loading" class="absolute inset-y-0 right-0 pr-3 flex items-center hidden">
                            <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600"></div>
                        </div>
                    </div>
                </div>

                <div id="daftar-barang" class="hidden mb-6">
                    <h4 class="text-md font-semibold text-gray-900 mb-3">Hasil Pencarian</h4>
                    <div class="bg-gray-50 rounded-lg p-4 max-h-60 overflow-y-auto">
                        <div id="list-barang" class="space-y-2"></div>
                    </div>
                </div>

                <div id="form-jumlah" class="hidden mb-6">
                    <h4 class="text-md font-semibold text-gray-900 mb-3">Barang yang Dipilih</h4>
                    <div class="bg-blue-50 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <span id="nama-barang-dipilih" class="font-medium text-gray-900"></span>
                                <span id="kode-barang-dipilih" class="text-sm text-gray-600 ml-2"></span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="flex-1">
                                <label class="block text-gray-700 text-sm font-medium mb-2" for="jumlah-barang">Jumlah</label>
                                <input
                                    type="number"
                                    id="jumlah-barang"
                                    min="1"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                    placeholder="Masukkan jumlah">
                            </div>
                            <div class="flex-1">
                                <label class="block text-gray-700 text-sm font-medium mb-2" for="satuan-barang">Satuan</label>
                                <input
                                    type="text"
                                    id="satuan-barang"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                    placeholder="Satuan"
                                    readonly>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end space-x-3">
                            <button
                                type="button"
                                id="batal-pilih"
                                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-300">
                                Batal
                            </button>
                            <button
                                type="button"
                                id="tambah-ke-keranjang"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                                Tambah ke Daftar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Daftar Barang yang Diminta</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Kode Barang</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Nama Barang</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Jumlah</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Satuan</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-permintaan">
                        <tr id="empty-state">
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-shopping-cart text-4xl mb-2 text-gray-300"></i>
                                <p>Belum ada barang yang ditambahkan</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end">
            <button
                type="button"
                id="submit-permintaan"
                class="bg-blue-600 text-white px-12 py-3 rounded-lg font-medium hover:bg-blue-700 transition duration-300 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                disabled>
                Submit Permintaan
            </button>
        </div>

        @include('permintaan.partials.modals')
    </div>
</div>

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
</script>
<script src="{{ asset('js/permintaan.js') }}"></script>
@endpush
@endsection
