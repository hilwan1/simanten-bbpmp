<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
    <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-4">
        <div class="flex items-center gap-3 flex-1">
            <button @click="sidebarOpen = !sidebarOpen"
                class="hamburger-btn lg:hidden text-gray-600 hover:text-blue-600 hover:bg-gray-100 transition-colors duration-200"
                aria-label="Buka menu">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                    @yield('page-title', 'Dashboard Admin')
                </h1>
                <p class="text-gray-600 text-xs sm:text-sm mt-1">
                    @yield('page-subtitle', 'Sistem Manajemen Barang Milik Negara')
                </p>
            </div>
        </div>

        <div class="flex items-center space-x-2 sm:space-x-3 w-full sm:w-auto">
            <div class="flex space-x-2">
                @include('layouts.partials.modal-tambah-barang')
            </div>
        </div>
        <div class="flex items-center space-x-2 sm:space-x-3 w-full sm:w-auto">
            <div class="flex space-x-2">
                @include('layouts.partials.modal-tambah-kendaraan')
            </div>
        </div>
    </div>
</header>
