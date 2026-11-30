@extends('layouts.app')

@section('title', 'Peminjaman Alat Transportasi')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/peminjaman-kendaraan.css') }}">
@endpush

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
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Peminjaman Kendaraan</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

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

            <form action="{{ route('peminjaman.kendaraan.store') }}"
                  method="POST"
                  id="formPeminjaman"
                  data-available-url="{{ route('peminjaman.kendaraan.get-available-vehicles') }}"
                  data-pegawai-url="{{ route('peminjaman.kendaraan.get-pegawai') }}">
                @csrf

                <div class="mb-8">
                    <h3 class="text-md font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-user-circle text-blue-500 mr-2"></i> Data Pemohon
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-900 text-sm font-medium mb-2" for="unit_kerja">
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

                        <div>
                            <label class="block text-gray-900 text-sm font-medium mb-2" for="nama_pegawai">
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

                        <div>
                            <label class="block text-gray-900 text-sm font-medium mb-2" for="tanggal_mulai">
                                Tanggal Mulai <span class="text-red-500">*</span>
                            </label>
                            <input type="date"
                                   id="tanggal_mulai"
                                   name="tanggal_mulai"
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 bg-white text-gray-900"
                                   required>
                        </div>

                        <div>
                            <label class="block text-gray-900 text-sm font-medium mb-2" for="tanggal_selesai">
                                Tanggal Selesai <span class="text-red-500">*</span>
                            </label>
                            <input type="date"
                                   id="tanggal_selesai"
                                   name="tanggal_selesai"
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 bg-white text-gray-900"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <h3 class="text-md font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-car text-green-500 mr-2"></i> Pilih Kendaraan
                        <span class="ml-2 text-sm text-gray-500">(Bisa pilih lebih dari satu)</span>
                    </h3>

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

                        <div id="filter-info" class="text-sm text-gray-600 mb-4 hidden">
                            <i class="fas fa-filter mr-1"></i>
                            Menampilkan: <span id="active-filter" class="font-medium">Semua kendaraan</span>
                        </div>

                        <div id="selected-counter" class="text-sm text-blue-600 mb-4 hidden">
                            <i class="fas fa-check-circle mr-1"></i>
                            <span id="selected-count">0</span> kendaraan terpilih
                        </div>
                    </div>

                    @if(!empty($kendaraan))
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="container-kendaraan">
                            @foreach($kendaraan as $item)
                                @include('peminjaman.partials.vehicle-card', ['item' => $item])
                            @endforeach
                        </div>

                        <div id="selected-vehicles-summary" class="mt-4 p-4 bg-blue-50 rounded-lg hidden">
                            <h4 class="font-medium text-blue-800 mb-2 flex items-center">
                                <i class="fas fa-list-check mr-2"></i>
                                Kendaraan yang Dipilih:
                            </h4>
                            <div id="selected-vehicles-list" class="space-y-2"></div>
                        </div>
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

                <div class="mb-8">
                    <h3 class="text-md font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-clipboard-list text-purple-500 mr-2"></i> Keperluan
                    </h3>

                    <div>
                        <label class="block text-gray-900 text-sm font-medium mb-2" for="keperluan">
                            Deskripsi Keperluan <span class="text-red-500">*</span>
                        </label>
                        <textarea id="keperluan"
                                  name="keperluan"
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
@endsection

@push('scripts')
<script src="{{ asset('js/peminjaman-kendaraan.js') }}"></script>
@endpush
