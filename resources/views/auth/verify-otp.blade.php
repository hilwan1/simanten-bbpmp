@extends('layouts.auth')

@section('title', 'Verifikasi OTP - SIMANTEN')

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
            <h1 class="text-2xl font-bold text-gray-800">Verifikasi OTP</h1>
            <p class="text-gray-600 mt-2">Masukkan 6 digit kode OTP</p>
        </div>

        <!-- Form Container -->
        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <!-- Form OTP dengan 6 kotak -->
            <form method="POST" id="otpForm">
                @csrf
                
                <!-- Container untuk 6 kotak OTP -->
                <div class="mb-8">
                    <div class="flex justify-center space-x-3 mb-6">
                        @for ($i = 0; $i < 6; $i++)
                            <input 
                                type="text" 
                                maxlength="1" 
                                class="otp-box w-12 h-12 text-2xl font-bold text-center border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all"
                                data-index="{{ $i }}"
                                oninput="moveToNext(this, event)"
                                onkeydown="handleBackspace(this, event)"
                            >
                        @endfor
                    </div>
                    
                    <!-- Hidden input untuk menyimpan OTP lengkap -->
                    <input type="hidden" name="otp" id="fullOtp">
                    
                    <p class="text-sm text-gray-500 text-center">
                        Kode OTP telah dikirim ke email Anda
                    </p>
                </div>

                <!-- Tombol Verifikasi -->
                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-lg font-medium hover:from-blue-700 hover:to-blue-800 focus:ring-4 focus:ring-blue-200 transition-all duration-300 shadow-md"
                    onclick="collectOtp()">
                    Verifikasi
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

        <!-- Informasi -->
        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                <div>
                    <p class="text-blue-700 text-sm">
                        Pastikan memasukkan 6 digit kode OTP dengan benar. 
                        Kode akan kadaluarsa dalam 5 menit.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .otp-box {
        transition: all 0.2s;
    }
    
    .otp-box:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .otp-box.filled {
        border-color: #10b981;
        background-color: #f0fdf4;
    }
</style>

<script>
    // Fungsi untuk pindah ke input berikutnya
    function moveToNext(input, event) {
        const value = input.value.replace(/[^0-9]/g, '');
        
        if (value) {
            input.value = value;
            input.classList.add('filled');
            
            // Pindah ke input berikutnya jika ada
            const nextIndex = parseInt(input.dataset.index) + 1;
            const nextInput = document.querySelector(`[data-index="${nextIndex}"]`);
            
            if (nextInput) {
                nextInput.focus();
            }
        } else {
            input.classList.remove('filled');
        }
        
        // Update hidden input
        updateFullOtp();
    }
    
    // Fungsi untuk handle backspace
    function handleBackspace(input, event) {
        if (event.key === 'Backspace' && !input.value) {
            // Kembali ke input sebelumnya
            const prevIndex = parseInt(input.dataset.index) - 1;
            const prevInput = document.querySelector(`[data-index="${prevIndex}"]`);
            
            if (prevInput) {
                prevInput.focus();
            }
        }
    }
    
    // Fungsi untuk mengumpulkan OTP dari semua kotak
    function collectOtp() {
        let otp = '';
        const inputs = document.querySelectorAll('.otp-box');
        
        inputs.forEach(input => {
            otp += input.value || '';
        });
        
        // Set nilai ke hidden input
        document.getElementById('fullOtp').value = otp;
        
        // Submit form
        document.getElementById('otpForm').submit();
    }
    
    // Fungsi untuk update hidden input secara real-time
    function updateFullOtp() {
        let otp = '';
        const inputs = document.querySelectorAll('.otp-box');
        
        inputs.forEach(input => {
            otp += input.value || '';
        });
        
        document.getElementById('fullOtp').value = otp;
    }
    
    // Auto-focus ke input pertama saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        const firstInput = document.querySelector('[data-index="0"]');
        if (firstInput) {
            firstInput.focus();
        }
    });
</script>
@endsection