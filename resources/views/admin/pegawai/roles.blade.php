@extends('layouts.admin2')

@section('title', 'Manajemen Role Pegawai')

@section('page-title', 'Manajemen Role Pegawai')
@section('page-subtitle', 'Kelola peran dan akses pengguna sistem')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
        <a href="{{ route('admin.pegawai.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            Pegawai
        </a>
    </div>
</li>
<li>
    <div class="flex items-center">
        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
        <span class="text-gray-700 font-medium">Manajemen Role</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">
    <!-- Header dengan tombol -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Manajemen Role Pegawai</h2>
            <p class="text-gray-600 text-sm sm:text-base mt-1">
                Kelola peran dan akses pengguna untuk setiap pegawai
            </p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.pegawai.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 sm:px-5 py-2.5 sm:py-3 rounded-lg transition-all duration-300 font-medium flex items-center shadow-sm hover:shadow">
                <i class="fas fa-arrow-left mr-2"></i>
                <span>Kembali</span>
            </a>
            <button type="button" 
                    onclick="openAssignRoleModal()"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg transition-all duration-300 font-medium flex items-center shadow-md hover:shadow-lg">
                <i class="fas fa-user-tag mr-2"></i>
                <span>Tambah Role</span>
            </button>
        </div>
    </div>

    <!-- Statistik Role -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($roleStats as $roleId => $stat)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Role {{ $stat['nama_role'] }}</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stat['jumlah'] }}</p>
                </div>
                <div class="p-3 bg-purple-50 rounded-lg">
                    <i class="fas fa-user-tag text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-users mr-2"></i>
                    <span>{{ $stat['jumlah'] }} pegawai memiliki role ini</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Search dan Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" 
                           id="searchInput" 
                           placeholder="Cari pegawai berdasarkan nama, NIP, atau email..."
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                </div>
            </div>
            <div class="flex space-x-3">
                <button id="btnSearch" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg transition-colors font-medium flex items-center justify-center">
                    <i class="fas fa-search mr-2"></i>
                    <span>Cari</span>
                </button>
                <button id="btnReset" 
                        class="px-4 py-2.5 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors font-medium">
                    <i class="fas fa-redo"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Table Pegawai dengan Role -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Pegawai</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NIP</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                        <th class="py-3 px-4 sm:px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($pegawai as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-3 px-4 sm:px-6 text-sm text-gray-800">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 sm:px-6">
                            <div class="font-medium text-gray-900">{{ $item->nama_lengkap }}</div>
                            <div class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-building mr-1"></i>{{ $item->timKerja->nama_timker ?? '-' }}
                            </div>
                        </td>
                        <td class="py-3 px-4 sm:px-6">
                            <div class="font-mono text-sm text-gray-800">{{ $item->nip }}</div>
                        </td>
                        <td class="py-3 px-4 sm:px-6">
                            <div class="flex flex-wrap gap-1">
                                @foreach($item->roles as $role)
                                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <span>{{ $role->nama_role }}</span>
                                    <button type="button" 
                                            onclick="removeRole('{{ $item->id_pegawai }}', '{{ $role->id_role }}', '{{ $item->nama_lengkap }}', '{{ $role->nama_role }}')"
                                            class="ml-1.5 text-purple-600 hover:text-purple-800">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-3 px-4 sm:px-6">
                            <div class="flex items-center space-x-2">
                                <button type="button" 
                                        onclick="openAssignRoleModalSingle('{{ $item->id_pegawai }}')"
                                        class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors flex items-center">
                                    <i class="fas fa-plus mr-1.5"></i>
                                    Tambah Role
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 px-6 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-user-tag text-4xl text-gray-300 mb-3"></i>
                                <p class="text-lg font-medium text-gray-600">Belum ada role yang ditetapkan</p>
                                <p class="text-sm text-gray-500 mt-1">Klik tombol "Tambah Role" untuk menetapkan role ke pegawai</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pegawai->hasPages())
        <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
            {{ $pegawai->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Base URL untuk API
const baseUrlRoles = "{{ url('admin/pegawai/roles') }}";

// Modal Tambah Role (untuk semua pegawai)
function openAssignRoleModal() {
    Swal.fire({
        title: 'Tambah Role ke Pegawai',
        html: `
            <form id="formAssignRole" class="space-y-4 text-left">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Pegawai *</label>
                    <select name="id_pegawai" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white" id="selectPegawai">
                        <option value="">Pilih Pegawai</option>
                        @foreach($pegawai as $p)
                            <option value="{{ $p->id_pegawai }}">
                                {{ $p->nama_lengkap }} ({{ $p->nip }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Role *</label>
                    <div class="space-y-2">
                        @foreach($roles as $role)
                        <div class="flex items-center">
                            <input type="radio" 
                                   name="id_role" 
                                   value="{{ $role->id_role }}" 
                                   class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                                   id="role_assign_{{ $role->id_role }}"
                                   required>
                            <label for="role_assign_{{ $role->id_role }}" class="ml-3 text-sm text-gray-700">
                                <span class="font-medium">{{ $role->nama_role }}</span>
                                <span class="text-gray-500 text-xs block">Jumlah pegawai: {{ $role->pegawai()->count() }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </form>
        `,
        width: '600px',
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#6b7280',
        showLoaderOnConfirm: true,
        preConfirm: () => {
            const form = document.getElementById('formAssignRole');
            const formData = new FormData(form);
            
            return fetch("{{ route('admin.pegawai.roles.assign') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
                return data;
            })
            .catch(error => {
                Swal.showValidationMessage(`Gagal: ${error.message}`);
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Role berhasil ditambahkan ke pegawai',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location.reload();
            });
        }
    });
}

// Modal Tambah Role untuk pegawai tertentu
function openAssignRoleModalSingle(pegawaiId) {
    // Ambil data pegawai untuk pre-select
    const select = document.getElementById('selectPegawai');
    const pegawaiName = select ? select.querySelector(`option[value="${pegawaiId}"]`)?.textContent : '';
    
    Swal.fire({
        title: 'Tambah Role untuk Pegawai',
        html: `
            <form id="formAssignRoleSingle" class="space-y-4 text-left">
                <input type="hidden" name="id_pegawai" value="${pegawaiId}">
                
                <div class="p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm font-medium text-blue-800">Pegawai:</p>
                    <p class="text-lg font-semibold text-blue-900">${pegawaiName}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Role *</label>
                    <div class="space-y-2">
                        @foreach($roles as $role)
                        <div class="flex items-center">
                            <input type="radio" 
                                   name="id_role" 
                                   value="{{ $role->id_role }}" 
                                   class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                                   id="role_single_{{ $role->id_role }}_${pegawaiId}"
                                   required>
                            <label for="role_single_{{ $role->id_role }}_${pegawaiId}" class="ml-3 text-sm text-gray-700">
                                <span class="font-medium">{{ $role->nama_role }}</span>
                                <span class="text-gray-500 text-xs block">Jumlah pegawai: {{ $role->pegawai()->count() }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </form>
        `,
        width: '600px',
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#6b7280',
        showLoaderOnConfirm: true,
        preConfirm: () => {
            const form = document.getElementById('formAssignRoleSingle');
            const formData = new FormData(form);
            
            return fetch("{{ route('admin.pegawai.roles.assign') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }
                return data;
            })
            .catch(error => {
                Swal.showValidationMessage(`Gagal: ${error.message}`);
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Role berhasil ditambahkan ke pegawai',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location.reload();
            });
        }
    });
}

// Hapus role dari pegawai
function removeRole(pegawaiId, roleId, pegawaiNama, roleNama) {
    Swal.fire({
        title: 'Hapus Role?',
        html: `Anda yakin ingin menghapus role <b>${roleNama}</b> dari <b>${pegawaiNama}</b>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280'
    }).then((result) => {
        if (result.isConfirmed) {
            // Kirim request untuk hapus role
            const formData = new FormData();
            formData.append('id_pegawai', pegawaiId);
            formData.append('id_role', roleId);
            
            fetch("{{ route('admin.pegawai.roles.remove') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Role berhasil dihapus dari pegawai',
                        confirmButtonColor: '#2563eb'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Gagal menghapus role',
                        confirmButtonColor: '#2563eb'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat menghapus role',
                    confirmButtonColor: '#2563eb'
                });
            });
        }
    });
}

// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const btnSearch = document.getElementById('btnSearch');
    const btnReset = document.getElementById('btnReset');
    
    if (btnSearch) {
        btnSearch.addEventListener('click', function() {
            let search = searchInput.value;
            let url = new URL(window.location.href);
            if (search) {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }
            window.location.href = url.toString();
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                btnSearch.click();
            }
        });
    }
    
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            window.location.href = "{{ route('admin.pegawai.roles.index') }}";
        });
    }
});
</script>
@endpush