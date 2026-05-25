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
    <!-- Header dengan tombol tambah -->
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

    <!-- Table Role yang tersedia -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Daftar Role Tersedia</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($roles as $role)
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 flex justify-between items-center">
                <div>
                    <span class="font-medium text-gray-800">{{ $role->nama_role }}</span>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $role->pegawai()->count() }} pegawai
                    </p>
                </div>
                <div class="flex space-x-2">
                    <button type="button" 
                            onclick="window.editRole('{{ $role->id_role }}', '{{ $role->nama_role }}')"
                            class="p-1.5 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors"
                            title="Edit Role">
                        <i class="fas fa-edit text-sm"></i>
                    </button>
                    <button type="button" 
                            onclick="window.deleteRole('{{ $role->id_role }}', '{{ $role->nama_role }}')"
                            class="p-1.5 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors"
                            title="Hapus Role">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Search dan Filter Pegawai -->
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
                       class="px-4 py-2.5 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors font-medium flex items-center justify-center">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Table Pegawai -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if(request('search'))
        <div class="px-4 sm:px-6 py-3 bg-blue-50 border-b border-blue-100 flex items-center justify-between">
            <div class="flex items-center text-sm text-blue-700">
                <i class="fas fa-filter mr-2"></i>
                Hasil pencarian untuk: <span class="font-semibold ml-1">"{{ request('search') }}"</span>
                &nbsp;&mdash;&nbsp; <span class="font-semibold">{{ $pegawai->total() }}</span> data ditemukan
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
                                            onclick="window.removeRoleFromPegawai('{{ $item->id_pegawai }}', '{{ $role->id_role }}', '{{ $item->nama_lengkap }}', '{{ $role->nama_role }}')"
                                            class="ml-1.5 text-purple-600 hover:text-purple-800">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                                @endforeach
                                <button type="button" 
                                        onclick="window.assignRoleToPegawai('{{ $item->id_pegawai }}', '{{ $item->nama_lengkap }}')"
                                        class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full border border-green-200">
                                    <i class="fas fa-plus mr-1"></i> Tambah Role
                                </button>
                            </div>
                        </td>
                        <td class="py-3 px-4 sm:px-6">
                            <div class="flex items-center space-x-2">
                                <button type="button" 
                                        onclick="window.openEditModal('{{ $item->id_pegawai }}')"
                                        class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" 
                                        onclick="window.confirmDelete('{{ $item->id_pegawai }}', '{{ $item->nama_lengkap }}')"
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

        <!-- Pagination -->
        @if($pegawai->hasPages())
        <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
            {{ $pegawai->appends(['search' => request('search')])->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';
    
    // Base URL untuk API
    const baseUrl = "{{ url('admin/pegawai') }}";
    const baseUrlRoles = "{{ url('admin/roles') }}";

    // ==================== ROLE MANAGEMENT ====================

    // Modal Tambah Role Baru
    function openTambahRoleModal() {
        Swal.fire({
            title: 'Tambah Role Baru',
            html: `
                <form id="formTambahRole" class="space-y-4 text-left">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Role *</label>
                        <input type="text" name="nama_role" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm role-name-input">
                        <div class="text-xs mt-1 role-name-feedback"></div>
                    </div>
                </form>
            `,
            width: '500px',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#6b7280',
            showLoaderOnConfirm: true,
            didOpen: () => {
                const roleNameInput = document.querySelector('.role-name-input');
                const roleNameFeedback = document.querySelector('.role-name-feedback');
                
                if (roleNameInput) {
                    roleNameInput.addEventListener('blur', function() {
                        const roleName = this.value.trim();
                        if (roleName) {
                            checkRoleName(roleName, null, roleNameFeedback);
                        } else {
                            roleNameFeedback.textContent = '';
                        }
                    });
                }
            },
            preConfirm: () => {
                const form = document.getElementById('formTambahRole');
                const formData = new FormData(form);
                
                const roleName = form.querySelector('input[name="nama_role"]').value.trim();
                if (!roleName) {
                    Swal.showValidationMessage('Nama role wajib diisi');
                    return false;
                }
                
                return fetch("{{ route('admin.roles.store') }}", {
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
                    text: 'Role berhasil ditambahkan',
                    confirmButtonColor: '#2563eb'
                }).then(() => {
                    window.location.reload();
                });
            }
        });
    }

    // Modal Edit Role
    function editRole(roleId, roleName) {
        Swal.fire({
            title: 'Edit Role',
            html: `
                <form id="formEditRole" class="space-y-4 text-left">
                    <input type="hidden" name="id" value="${roleId}">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Role *</label>
                        <input type="text" name="nama_role" value="${roleName}" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm role-name-input-edit">
                        <div class="text-xs mt-1 role-name-feedback-edit"></div>
                    </div>
                </form>
            `,
            width: '500px',
            showCancelButton: true,
            confirmButtonText: 'Update',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#6b7280',
            showLoaderOnConfirm: true,
            didOpen: () => {
                const roleNameInput = document.querySelector('.role-name-input-edit');
                const roleNameFeedback = document.querySelector('.role-name-feedback-edit');
                
                if (roleNameInput) {
                    const originalRoleName = roleName;
                    roleNameInput.addEventListener('blur', function() {
                        const newRoleName = this.value.trim();
                        if (newRoleName && newRoleName !== originalRoleName) {
                            checkRoleName(newRoleName, roleId, roleNameFeedback);
                        } else {
                            roleNameFeedback.textContent = '';
                        }
                    });
                }
            },
            preConfirm: () => {
                const form = document.getElementById('formEditRole');
                const formData = new FormData(form);
                formData.set('_method', 'PUT');
                
                const newRoleName = form.querySelector('input[name="nama_role"]').value.trim();
                if (!newRoleName) {
                    Swal.showValidationMessage('Nama role wajib diisi');
                    return false;
                }
                
                return fetch(`${baseUrlRoles}/${roleId}`, {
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
                    text: 'Role berhasil diupdate',
                    confirmButtonColor: '#2563eb'
                }).then(() => {
                    window.location.reload();
                });
            }
        });
    }

    // Hapus Role
    function deleteRole(roleId, roleName) {
        Swal.fire({
            title: 'Hapus Role?',
            html: `Anda yakin ingin menghapus role <b>${roleName}</b>?<br>
                   <span class="text-sm text-gray-500">Semua pegawai dengan role ini akan kehilangan akses</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`${baseUrlRoles}/${roleId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'X-HTTP-Method-Override': 'DELETE'
                    },
                    body: JSON.stringify({ _method: 'DELETE' })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Role berhasil dihapus',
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

    // Fungsi check nama role
    async function checkRoleName(roleName, roleId, feedbackElement) {
        try {
            const response = await fetch("{{ route('admin.roles.check-name') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ 
                    nama_role: roleName,
                    id: roleId 
                })
            });
            
            const data = await response.json();
            
            if (feedbackElement) {
                if (data.available) {
                    feedbackElement.textContent = 'Nama role tersedia';
                    feedbackElement.className = 'text-xs mt-1 text-green-600';
                } else {
                    feedbackElement.textContent = 'Nama role sudah digunakan';
                    feedbackElement.className = 'text-xs mt-1 text-red-600';
                }
            }
        } catch (error) {
            if (feedbackElement) {
                feedbackElement.textContent = 'Error cek nama role';
                feedbackElement.className = 'text-xs mt-1 text-red-600';
            }
        }
    }

    // ==================== PEGAWAI MANAGEMENT ====================

    // Assign Role ke Pegawai
    async function assignRoleToPegawai(pegawaiId, pegawaiNama) {
        try {
            const response = await fetch("{{ route('admin.roles.options') }}");
            const result = await response.json();
            
            if (!result.success) {
                throw new Error('Gagal memuat data role');
            }
            
            const roles = result.data;
            
            let roleOptions = '<option value="">Pilih Role</option>';
            roles.forEach(role => {
                roleOptions += `<option value="${role.id_role}">${role.nama_role}</option>`;
            });
            
            Swal.fire({
                title: 'Tambah Role ke Pegawai',
                html: `
                    <div class="space-y-4 text-left">
                        <div class="p-3 bg-blue-50 rounded-lg mb-4">
                            <p class="text-sm font-medium text-blue-800">Pegawai:</p>
                            <p class="text-lg font-semibold text-blue-900">${pegawaiNama}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Role *</label>
                            <select id="selectRoleForPegawai" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                                ${roleOptions}
                            </select>
                        </div>
                    </div>
                `,
                width: '500px',
                showCancelButton: true,
                confirmButtonText: 'Tambahkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    const roleSelect = document.getElementById('selectRoleForPegawai');
                    const selectedRoleId = roleSelect.value;
                    
                    if (!selectedRoleId) {
                        Swal.showValidationMessage('Pilih role terlebih dahulu');
                        return false;
                    }
                    
                    const formData = new FormData();
                    formData.append('id_role', selectedRoleId);
                    
                    return fetch(`${baseUrl}/${pegawaiId}/assign-role`, {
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
            
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message,
                confirmButtonColor: '#2563eb'
            });
        }
    }

    // Remove Role dari Pegawai
    function removeRoleFromPegawai(pegawaiId, roleId, pegawaiNama, roleNama) {
        Swal.fire({
            title: 'Hapus Role dari Pegawai?',
            html: `Anda yakin ingin menghapus role <b>${roleNama}</b> dari <b>${pegawaiNama}</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('id_role', roleId);
                
                fetch(`${baseUrl}/${pegawaiId}/remove-role`, {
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

    function openTambahModal() {
    Swal.fire({
        title: 'Tambah Pegawai Baru',
        html: `
            <form id="formTambah" class="space-y-4 text-left">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="nama_lengkap" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIP (18 digit) *</label>
                        <input type="text" name="nip" required maxlength="18"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm nip-input-tambah">
                        <div class="text-xs mt-1 nip-feedback-tambah"></div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm email-input-tambah">
                        <div class="text-xs mt-1 email-feedback-tambah"></div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
                        <input type="text" name="no_hp"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tim Kerja *</label>
                    <select name="id_timker" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                        <option value="">Pilih Tim Kerja</option>
                        @foreach($timkerja as $tk)
                            <option value="{{ $tk->id_timker }}">{{ $tk->nama_timker }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                    <select name="roles[]" multiple
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white h-32">
                        @foreach($roles as $role)
                            <option value="{{ $role->id_role }}">{{ $role->nama_role }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Tahan Ctrl/Cmd untuk memilih multiple role</p>
                </div>
            </form>
        `,
        width: '700px',
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#6b7280',
        showLoaderOnConfirm: true,
        didOpen: () => {
            setupValidation('tambah');
        },
        preConfirm: () => {
            const form = document.getElementById('formTambah');
            const formData = new FormData(form);
            
            const roleSelect = form.querySelector('select[name="roles[]"]');
            const selectedRoles = Array.from(roleSelect.selectedOptions).map(option => option.value);
            formData.delete('roles[]');
            formData.append('roles', JSON.stringify(selectedRoles));
            
            const nip = form.querySelector('input[name="nip"]').value;
            if (nip.length !== 18) {
                Swal.showValidationMessage('NIP harus 18 digit angka');
                return false;
            }
            
            return fetch("{{ route('admin.pegawai.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json'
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
                text: 'Pegawai berhasil ditambahkan',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location.reload();
            });
        }
    });
}

    // Modal Edit Pegawai
    async function openEditModal(id) {
        try {
            const response = await fetch(`${baseUrl}/${id}`);
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response bukan JSON');
            }
            
            const result = await response.json();
            
            if (!result.success) {
                throw new Error(result.message || 'Gagal memuat data');
            }
            
            const pegawai = result.data;
            const roleIds = pegawai.roles ? pegawai.roles.map(role => role.id_role) : [];
            
            let roleOptions = '';
            @foreach($roles as $role)
                const isSelected_{{ $role->id_role }} = roleIds.includes({{ $role->id_role }}) ? 'selected' : '';
                roleOptions += `<option value="{{ $role->id_role }}" ${isSelected_{{ $role->id_role }}}>{{ $role->nama_role }}</option>`;
            @endforeach
            
            Swal.fire({
    title: 'Edit Data Pegawai',
    html: `
        <form id="formEdit" class="space-y-4 text-left">
            <input type="hidden" name="id" value="${pegawai.id_pegawai}">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" value="${pegawai.nama_lengkap || ''}" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIP (18 digit) *</label>
                    <input type="text" name="nip" value="${pegawai.nip || ''}" required maxlength="18"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm nip-input-edit">
                    <div class="text-xs mt-1 nip-feedback-edit"></div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="${pegawai.email || ''}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm email-input-edit">
                    <div class="text-xs mt-1 email-feedback-edit"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
                    <input type="text" name="no_hp" value="${pegawai.no_hp || ''}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tim Kerja *</label>
                <select name="id_timker" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white" id="edit_id_timker">
                    <option value="">Pilih Tim Kerja</option>
                    @foreach($timkerja as $tk)
                        <option value="{{ $tk->id_timker }}">{{ $tk->nama_timker }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                <select name="roles[]" multiple
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white h-32" id="edit_roles_select">
                    ${roleOptions}
                </select>
                <p class="text-xs text-gray-500 mt-1">Tahan Ctrl/Cmd untuk memilih multiple role</p>
            </div>
        </form>
        
                `,
                width: '700px',
                showCancelButton: true,
                confirmButtonText: 'Update',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                showLoaderOnConfirm: true,
                didOpen: () => {
                    const timKerjaSelect = document.getElementById('edit_id_timker');
                    if (timKerjaSelect && pegawai.id_timker) {
                        timKerjaSelect.value = pegawai.id_timker;
                    }
                    
                    setupValidation('edit');
                },
                preConfirm: () => {
                    const form = document.getElementById('formEdit');
                    const formData = new FormData(form);
                    
                    const roleSelect = form.querySelector('#edit_roles_select');
                    const selectedRoles = Array.from(roleSelect.selectedOptions).map(option => option.value);
                    
                    formData.delete('roles[]');
                    formData.append('roles', JSON.stringify(selectedRoles));
                    formData.append('_method', 'PUT');
                    
                    return fetch(`${baseUrl}/${pegawai.id_pegawai}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(async response => {
                        if (!response.ok) {
                            const text = await response.text();
                            throw new Error(`HTTP ${response.status}`);
                        }
                        
                        const contentType = response.headers.get('content-type');
                        if (!contentType || !contentType.includes('application/json')) {
                            throw new Error('Response bukan JSON format');
                        }
                        
                        return response.json();
                    })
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
                        text: 'Data pegawai berhasil diupdate',
                        confirmButtonColor: '#2563eb'
                    }).then(() => {
                        window.location.reload();
                    });
                }
            });
            
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message,
                confirmButtonColor: '#2563eb'
            });
        }
    }

    // ==================== VALIDATION FUNCTIONS ====================

    function setupValidation(type = 'tambah') {
        const nipInput = document.querySelector(`.nip-input-${type}`);
        const emailInput = document.querySelector(`.email-input-${type}`);
        const nipFeedback = document.querySelector(`.nip-feedback-${type}`);
        const emailFeedback = document.querySelector(`.email-feedback-${type}`);
        
        if (nipInput) {
            nipInput.addEventListener('input', function() {
                let nip = this.value.replace(/\D/g, '');
                this.value = nip;
                if (nip.length === 18) {
                    checkNip(nip, type, nipFeedback);
                } else if (nip.length > 0) {
                    nipFeedback.textContent = 'NIP harus 18 digit';
                    nipFeedback.className = 'text-xs mt-1 text-red-600';
                } else {
                    nipFeedback.textContent = '';
                }
            });
        }
        
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const email = this.value;
                if (email) {
                    checkEmail(email, type, emailFeedback);
                } else {
                    emailFeedback.textContent = '';
                }
            });
        }
    }

    async function checkNip(nip, type, feedbackElement) {
        const id = type === 'edit' ? document.querySelector('input[name="id"]')?.value : null;
        
        try {
            const response = await fetch("{{ route('admin.pegawai.check-nip') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ nip, id })
            });
            
            const data = await response.json();
            
            if (feedbackElement) {
                if (data.available) {
                    feedbackElement.textContent = 'NIP tersedia';
                    feedbackElement.className = 'text-xs mt-1 text-green-600';
                } else {
                    feedbackElement.textContent = 'NIP sudah terdaftar';
                    feedbackElement.className = 'text-xs mt-1 text-red-600';
                }
            }
        } catch (error) {
            if (feedbackElement) {
                feedbackElement.textContent = 'Error cek NIP';
                feedbackElement.className = 'text-xs mt-1 text-red-600';
            }
        }
    }

    async function checkEmail(email, type, feedbackElement) {
        const id = type === 'edit' ? document.querySelector('input[name="id"]')?.value : null;
        
        try {
            const response = await fetch("{{ route('admin.pegawai.check-email') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ email, id })
            });
            
            const data = await response.json();
            
            if (feedbackElement) {
                if (data.available) {
                    feedbackElement.textContent = 'Email tersedia';
                    feedbackElement.className = 'text-xs mt-1 text-green-600';
                } else {
                    feedbackElement.textContent = 'Email sudah terdaftar';
                    feedbackElement.className = 'text-xs mt-1 text-red-600';
                }
            }
        } catch (error) {
            if (feedbackElement) {
                feedbackElement.textContent = 'Error cek email';
                feedbackElement.className = 'text-xs mt-1 text-red-600';
            }
        }
    }

    function confirmDelete(id, nama) {
        Swal.fire({
            title: 'Hapus Pegawai?',
            html: `Anda yakin ingin menghapus <b>${nama}</b>?<br>
                   <span class="text-sm text-gray-500">Data yang dihapus tidak dapat dikembalikan</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`${baseUrl}/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'X-HTTP-Method-Override': 'DELETE'
                    },
                    body: JSON.stringify({ _method: 'DELETE' })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Pegawai berhasil dihapus',
                            confirmButtonColor: '#2563eb'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Gagal menghapus pegawai',
                            confirmButtonColor: '#2563eb'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan saat menghapus',
                        confirmButtonColor: '#2563eb'
                    });
                });
            }
        });
    }

    // ==================== EXPOSE FUNCTIONS TO GLOBAL SCOPE ====================
    window.openTambahRoleModal = openTambahRoleModal;
    window.editRole = editRole;
    window.deleteRole = deleteRole;
    window.assignRoleToPegawai = assignRoleToPegawai;
    window.removeRoleFromPegawai = removeRoleFromPegawai;
    window.openTambahModal = openTambahModal;
    window.openEditModal = openEditModal;
    window.confirmDelete = confirmDelete;

})();
</script>
@endpush