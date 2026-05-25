<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logos.svg') }}">
    <link rel="alternate icon" href="{{ asset('images/icon.png') }}">
    <title>Lupa Password - SIMANTEN</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #ffffff;
            min-height: 100vh;
        }
        
        .form-container {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e7eb;
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo dan Header -->
        <div class="flex flex-col items-center mb-10">
            <div class="mb-5">
                <img 
                    src="{{ asset('images/new-logo-bw.png') }}" 
                    alt="Logo SIMANTEN"
                    class="h-14 object-contain"
                >
            </div>
            
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Lupa Password</h1>
            <p class="text-gray-600 text-center max-w-xs">
                Masukkan email terdaftar untuk menerima kode verifikasi OTP
            </p>
        </div>

        <!-- Form Container -->
        <div class="form-container bg-white p-8 rounded-xl">
            <form method="POST">
                @csrf
                
                <!-- Input Email -->
                <div class="mb-6">
                    <label for="email" class="block text-gray-700 font-medium mb-3">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input 
                            type="email" 
                            id="email" 
                            name="email"
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                            placeholder="nama@email.com" 
                            required
                        >
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        Pastikan email yang Anda masukkan sudah terdaftar di sistem
                    </p>
                </div>

                <!-- Tombol Kirim OTP -->
                <button 
                    type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium transition-colors duration-200 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Kirim Kode OTP
                </button>
            </form>

            <!-- Link Kembali ke Login -->
            <div class="mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('login') }}" class="flex items-center justify-center text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke halaman login
                </a>
            </div>
        </div>

        <!-- Informasi tambahan -->
        <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-100">
            <div class="flex">
                <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                <div>
                    <p class="text-gray-700 text-sm">
                        Kode OTP akan dikirim ke email Anda. Jika tidak menerima email, 
                        periksa folder spam atau permintaan pengiriman ulang setelah 60 detik.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>