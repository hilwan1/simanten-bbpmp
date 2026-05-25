@extends('layouts.auth')

@section('title', 'Reset Password - SIMANTEN')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
    <div class="w-full max-w-md">
        <!-- Logo dan Header -->
        <div class="text-center mb-8">
            <div class="mb-4">
                <img 
                    src="{{ asset('images/new-logo-bw.png') }}" 
                    alt="Logo"
                    class="h-12 mx-auto"
                >
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Reset Password</h1>
            <p class="text-gray-600 mt-1">Buat password baru untuk akun Anda</p>
        </div>

        <!-- Form Container -->
        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <form method="POST">
                @csrf
                
                <!-- Password Baru -->
                <div class="mb-4">
                    <div class="relative">
                        <input 
                            type="password" 
                            name="password"
                            class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            placeholder="Password baru"
                            required
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <button type="button" onclick="togglePassword(this)" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-6">
                    <div class="relative">
                        <input 
                            type="password" 
                            name="password_confirmation"
                            class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            placeholder="Konfirmasi password"
                            required
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <button type="button" onclick="togglePassword(this)" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-lg font-medium hover:from-blue-700 hover:to-blue-800 focus:ring-4 focus:ring-blue-200 transition-all duration-300 shadow-md">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Password
                </button>
            </form>

            <!-- Link Kembali -->
            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke halaman login
                </a>
            </div>
        </div>

        <!-- Pesan Singkat -->
        <div class="mt-4 p-3 bg-blue-50 rounded-lg">
            <p class="text-blue-700 text-sm text-center">
                <i class="fas fa-info-circle mr-2"></i>
                Pastikan password Anda aman dan mudah diingat
            </p>
        </div>
    </div>
</div>

<script>
    // Fungsi toggle show/hide password
    function togglePassword(button) {
        const input = button.closest('.relative').querySelector('input');
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }
</script>
@endsection