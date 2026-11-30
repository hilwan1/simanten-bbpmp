@extends('layouts.admin2')

@section('title', 'Data Kendaraan - Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-kendaraan.css') }}">
@endpush

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-angle-right text-gray-400"></i>
        <span class="ml-1 text-gray-700">Data Kendaraan</span>
    </div>
</li>
@endsection

@section('main-content')
<div id="kendaraan-page" data-base-url="{{ url('/admin') }}" class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <form method="GET" action="{{ route('admin.kendaraan.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4">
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
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg flex items-center justify-center gap-2 font-medium">
                    <i class="fas fa-search"></i>
                    Terapkan Filter
                </button>

                <button type="button"
                        onclick="openSupirModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 py-2.5 rounded-lg flex items-center justify-center gap-2 font-medium border">
                    <i class="fas fa-id-card"></i>
                    Daftar Sopir
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-200 bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-900">Daftar Kendaraan</h3>
            <p class="text-sm text-gray-600">
                Total {{ $kendaraan->total() }} kendaraan ditemukan
            </p>
        </div>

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
                                <button type="button"
                                        onclick="openEditModal({{ $item->id_kendaraan }})"
                                        class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                                    <i class="fas fa-edit mr-1.5 text-xs"></i>
                                    Edit
                                </button>

                                <button type="button"
                                        onclick="openDeleteModal({{ $item->id_kendaraan }}, {{ Js::from($item->nama_kendaraan) }})"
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

        @if($kendaraan->total() > 0)
        <div class="px-5 sm:px-6 py-4 border-t border-gray-200 bg-gray-50/30">
            {{ $kendaraan->links() }}
        </div>
        @endif
    </div>
</div>

@include('admin.kendaraan.partials.modal-edit')
@include('admin.kendaraan.partials.modal-delete')
@include('admin.kendaraan.partials.modal-supir')
@include('admin.kendaraan.partials.modal-delete-supir')
@endsection

@push('scripts')
<script src="{{ asset('js/admin-kendaraan.js') }}"></script>
@endpush
