@extends('layouts.admin2')

@section('title', 'Informasi Akun Admin')
@section('page-title', 'Informasi Akun Admin')
@section('page-subtitle', 'Kelola informasi profil dan keamanan password admin')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
        <span class="text-gray-700 font-medium">Informasi Akun</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-blue-600 text-white flex items-center justify-center text-xl font-bold flex-shrink-0">
                    {{ $initials }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl font-bold text-gray-900">{{ $admin->nama_lengkap }}</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            Administrator
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">{{ $admin->email }}</p>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-500 mt-2">
                        <span><i class="fas fa-user mr-1"></i>{{ '@' . $admin->username }}</span>
                        <span><i class="fas fa-id-badge mr-1"></i>NIP: {{ $admin->nip ?: '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="text-xs sm:text-sm text-gray-500 sm:text-right">
                <p>Terakhir diperbarui</p>
                <p class="font-medium text-gray-700 mt-0.5">
                    {{ $admin->updated_at ? $admin->updated_at->format('d M Y, H:i') : '-' }}
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-200">
                <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Informasi Akun</h3>
                    <p class="text-sm text-gray-500">Perbarui identitas akun administrator</p>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.akun.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="nama_lengkap">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="nama_lengkap"
                           name="nama_lengkap"
                           value="{{ old('nama_lengkap', $admin->nama_lengkap) }}"
                           required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    @error('nama_lengkap')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="username">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="username"
                           name="username"
                           value="{{ old('username', $admin->username) }}"
                           required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    @error('username')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="email">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $admin->email) }}"
                           required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="nip">
                        NIP
                    </label>
                    <input type="text"
                           id="nip"
                           name="nip"
                           value="{{ old('nip', $admin->nip) }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    @error('nip')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-200">
                <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-lock"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Ubah Password</h3>
                    <p class="text-sm text-gray-500">Gunakan minimal 8 karakter untuk keamanan akun</p>
                </div>
            </div>

            @if(session('success_password'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success_password') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.akun.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div x-data="{ show: false }">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="current_password">
                        Password Saat Ini <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'"
                               id="current_password"
                               name="current_password"
                               required
                               class="w-full px-3 py-2.5 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <button type="button"
                                @click="show = !show"
                                class="absolute inset-y-0 right-0 px-3 text-gray-400 hover:text-gray-600"
                                aria-label="Tampilkan atau sembunyikan password saat ini">
                            <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @error('current_password', 'passwordUpdate')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div x-data="{ show: false }">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="new_password">
                        Password Baru <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'"
                               id="new_password"
                               name="new_password"
                               minlength="8"
                               required
                               class="w-full px-3 py-2.5 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <button type="button"
                                @click="show = !show"
                                class="absolute inset-y-0 right-0 px-3 text-gray-400 hover:text-gray-600"
                                aria-label="Tampilkan atau sembunyikan password baru">
                            <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @error('new_password', 'passwordUpdate')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div x-data="{ show: false }">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="new_password_confirmation">
                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'"
                               id="new_password_confirmation"
                               name="new_password_confirmation"
                               minlength="8"
                               required
                               class="w-full px-3 py-2.5 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <button type="button"
                                @click="show = !show"
                                class="absolute inset-y-0 right-0 px-3 text-gray-400 hover:text-gray-600"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password baru">
                            <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @error('new_password_confirmation', 'passwordUpdate')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg transition-colors flex items-center gap-2">
                        <i class="fas fa-key"></i>
                        <span>Perbarui Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
