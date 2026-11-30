@extends('layouts.admin2')

@section('title', 'Manajemen Pegawai')

@section('page-title', 'Manajemen Pegawai')
@section('page-subtitle', 'Kelola data pegawai dan peran pengguna')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
        <span class="text-gray-700 font-medium">Manajemen Pegawai</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Daftar Pegawai</h2>
            <p class="text-gray-600 text-sm sm:text-base mt-1">
                Kelola data pegawai, tim kerja, dan peran pengguna sistem
            </p>
        </div>
        <div class="flex space-x-3">
            <button type="button"
                    onclick="window.openTambahRoleModal()"
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 sm:px-5 py-2.5 sm:py-3 rounded-lg transition-all duration-300 font-medium flex items-center shadow-md hover:shadow-lg">
                <i class="fas fa-plus-circle mr-2"></i>
                <span>Tambah Role</span>
            </button>
            <button type="button"
                    onclick="window.openTambahModal()"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg transition-all duration-300 font-medium flex items-center shadow-md hover:shadow-lg">
                <i class="fas fa-user-plus mr-2"></i>
                <span>Tambah Pegawai</span>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Daftar Role Tersedia</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($roles as $role)
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 flex justify-between items-center">
                <div>
                    <span class="font-medium text-gray-800">{{ $role->nama_role }}</span>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $role->pegawai_count }} pegawai
                    </p>
                </div>
                <div class="flex space-x-2">
                    <button type="button"
                            onclick="window.editRole({{ Js::from($role->id_role) }}, {{ Js::from($role->nama_role) }})"
                            class="p-1.5 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors"
                            title="Edit Role">
                        <i class="fas fa-edit text-sm"></i>
                    </button>
                    <button type="button"
                            onclick="window.deleteRole({{ Js::from($role->id_role) }}, {{ Js::from($role->nama_role) }})"
                            class="p-1.5 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors"
                            title="Hapus Role">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
        <form method="GET" action="{{ route('admin.pegawai.index') }}" id="searchForm">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="lg:col-span-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                               id="searchInput"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari berdasarkan nama, NIP, atau email..."
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                    </div>
                </div>
                <div class="flex space-x-3">
                    <button type="submit"
                            id="btnSearch"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg transition-colors font-medium flex items-center justify-center">
                        <i class="fas fa-search mr-2"></i>
                        <span>Cari</span>
                    </button>
                    <a href="{{ route('admin.pegawai.index') }}"
                       id="btnReset"
                       class="px-4 py-2.5 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors font-medium flex items-center justify-center"
                       aria-label="Reset pencarian">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if(request('search'))
        <div class="px-4 sm:px-6 py-3 bg-blue-50 border-b border-blue-100 flex items-center justify-between">
            <div class="flex items-center text-sm text-blue-700">
                <i class="fas fa-filter mr-2"></i>
                Hasil pencarian untuk: <span class="font-semibold ml-1">"{{ request('search') }}"</span>,
                <span class="font-semibold ml-1">{{ $pegawai->total() }}</span> data ditemukan
            </div>
            <a href="{{ route('admin.pegawai.index') }}" class="text-xs text-blue-600 hover:text-blue-800 underline">Hapus filter</a>
        </div>
        @endif
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NIP</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tim Kerja</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($pegawai as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-3 px-4 sm:px-6 text-sm text-gray-800">{{ $loop->iteration + (($pegawai->currentPage() - 1) * $pegawai->perPage()) }}</td>
                        <td class="py-3 px-4 sm:px-6">
                            <div class="font-medium text-gray-900">{{ $item->nama_lengkap }}</div>
                            @if($item->no_hp)
                            <div class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-phone mr-1"></i>{{ $item->no_hp }}
                            </div>
                            @endif
                        </td>
                        <td class="py-3 px-4 sm:px-6">
                            <div class="font-mono text-sm text-gray-800">{{ $item->nip }}</div>
                        </td>
                        <td class="py-3 px-4 sm:px-6">
                            @if($item->email)
                            <div class="text-sm text-gray-800 flex items-center">
                                <i class="fas fa-envelope mr-2 text-gray-400"></i>
                                {{ $item->email }}
                            </div>
                            @else
                            <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 sm:px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $item->timKerja->nama_timker ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 sm:px-6">
                            <div class="flex flex-wrap gap-1">
                                @foreach($item->roles as $role)
                                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <span>{{ $role->nama_role }}</span>
                                    <button type="button"
                                            onclick="window.removeRoleFromPegawai({{ Js::from($item->id_pegawai) }}, {{ Js::from($role->id_role) }}, {{ Js::from($item->nama_lengkap) }}, {{ Js::from($role->nama_role) }})"
                                            class="ml-1.5 text-purple-600 hover:text-purple-800"
                                            aria-label="Hapus role">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                                @endforeach
                                <button type="button"
                                        onclick="window.assignRoleToPegawai({{ Js::from($item->id_pegawai) }}, {{ Js::from($item->nama_lengkap) }})"
                                        class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full border border-green-200">
                                    <i class="fas fa-plus mr-1"></i> Tambah Role
                                </button>
                            </div>
                        </td>
                        <td class="py-3 px-4 sm:px-6">
                            <div class="flex items-center space-x-2">
                                <button type="button"
                                        onclick="window.openEditModal({{ Js::from($item->id_pegawai) }})"
                                        class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button"
                                        onclick="window.confirmDelete({{ Js::from($item->id_pegawai) }}, {{ Js::from($item->nama_lengkap) }})"
                                        class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 px-6 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-users text-4xl text-gray-300 mb-3"></i>
                                <p class="text-lg font-medium text-gray-600">Belum ada data pegawai</p>
                                <p class="text-sm text-gray-500 mt-1">Klik tombol "Tambah Pegawai" untuk menambahkan data baru</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pegawai->hasPages())
        <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
            {{ $pegawai->appends(['search' => request('search')])->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script id="pegawai-config" type="application/json">
{!! json_encode([
    'baseUrl' => url('admin/pegawai'),
    'baseUrlRoles' => url('admin/roles'),
    'routes' => [
        'rolesStore' => route('admin.roles.store'),
        'rolesCheckName' => route('admin.roles.check-name'),
        'rolesOptions' => route('admin.roles.options'),
        'pegawaiStore' => route('admin.pegawai.store'),
        'checkNip' => route('admin.pegawai.check-nip'),
        'checkEmail' => route('admin.pegawai.check-email'),
    ],
    'roles' => $roles->map(fn ($r) => ['id_role' => $r->id_role, 'nama_role' => $r->nama_role])->values(),
    'timkerja' => $timkerja->map(fn ($t) => ['id_timker' => $t->id_timker, 'nama_timker' => $t->nama_timker])->values(),
]) !!}
</script>
<script src="{{ asset('js/admin-pegawai.js') }}"></script>
@endpush
