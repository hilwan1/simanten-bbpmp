<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logos.svg') }}">
    <link rel="alternate icon" href="{{ asset('images/icon.png') }}">
    <title>@yield('title', 'Simanten - Admin Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* MODERN SIDEBAR STYLING */
        .sidebar {
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transform: translateX(0);
            transition: transform 0.3s ease, width 0.3s ease;
        }

        /* Sidebar Mobile Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 29;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Mobile: sidebar keluar dari kiri */
        @media (max-width: 1023px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 30;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .sidebar-overlay.show {
                display: block;
            }
            
            /* Pastikan sidebar tidak terlalu lebar di mobile */
            .sidebar:not(.collapsed) {
                width: 280px !important;
            }
            
            /* Menu items lebih besar untuk touch */
            .menu-item {
                padding: 0.75rem 1rem;
                margin: 0.25rem 0.5rem;
            }
            
            .menu-icon {
                width: 1.5rem;
                height: 1.5rem;
                font-size: 1.1rem;
            }
            
            .logout-btn {
                padding: 0.75rem 1rem;
            }
        }

        /* Desktop: sidebar tetap terlihat */
        @media (min-width: 1024px) {
            .sidebar {
                transform: translateX(0) !important;
            }
            
            .sidebar-overlay {
                display: none !important;
            }
        }

        /* Logo Area - Minimalist */
        .logo-container {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #f3f4f6;
        }

        /* Section Label - Small Gray Text */
        .section-label {
            font-size: 0.6875rem;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 1rem 0.5rem 1rem;
            margin-top: 0.5rem;
        }

        /* Menu Items - Clean Minimalist */
        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.625rem 1rem;
            color: #6b7280;
            transition: all 0.15s ease;
            text-decoration: none;
            position: relative;
            font-size: 0.875rem;
            font-weight: 500;
            margin: 0.125rem 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
        }

        .menu-item:hover {
            background-color: #f9fafb;
            color: #111827;
        }

        .menu-item.active {
            background-color: #eff6ff;
            color: #2563eb;
        }

        /* Icon - Simple Circle or Plain */
        .menu-icon {
            width: 1.25rem;
            height: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }

        /* Menu Text */
        .menu-text {
            margin-left: 0.75rem;
            white-space: nowrap;
            flex: 1;
        }

        /* Badge Styles */
        .menu-badge {
            margin-left: auto;
            background-color: #dbeafe;
            color: #2563eb;
            font-size: 0.6875rem;
            padding: 0.125rem 0.5rem;
            border-radius: 0.375rem;
            font-weight: 600;
            min-width: 1.25rem;
            text-align: center;
        }

        .menu-item.active .menu-badge {
            background-color: #2563eb;
            color: #ffffff;
        }

        .notification-badge {
            margin-left: auto;
            background-color: #ef4444;
            color: white;
            font-size: 0.6875rem;
            font-weight: 700;
            padding: 0.125rem 0.5rem;
            border-radius: 0.375rem;
            min-width: 1.25rem;
            text-align: center;
        }

        .badge-new {
            margin-left: auto;
            background-color: #ef4444;
            color: white;
            font-size: 0.625rem;
            font-weight: 700;
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
            text-transform: uppercase;
        }

        /* Chevron for expandable menus */
        .menu-chevron {
            margin-left: auto;
            color: #9ca3af;
            font-size: 0.75rem;
            transition: transform 0.2s ease;
        }

        .menu-chevron.rotated {
            transform: rotate(90deg);
        }

        /* Logout Button */
        .logout-btn {
            display: flex;
            align-items: center;
            padding: 0.625rem 1rem;
            color: #6b7280;
            margin: 0.125rem 0.5rem;
            transition: all 0.15s ease;
            background: transparent;
            border: none;
            width: calc(100% - 1rem);
            cursor: pointer;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.5rem;
        }

        .logout-btn:hover {
            background-color: #fef2f2;
            color: #dc2626;
        }

        /* Custom Scrollbar - Minimal */
        .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: #e5e7eb transparent;
            -webkit-overflow-scrolling: touch;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background-color: transparent;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: #e5e7eb;
            border-radius: 9999px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background-color: #d1d5db;
        }

        /* Collapsed Sidebar */
        .sidebar.collapsed .menu-text,
        .sidebar.collapsed .menu-badge,
        .sidebar.collapsed .notification-badge,
        .sidebar.collapsed .menu-chevron,
        .sidebar.collapsed .section-label {
            display: none;
        }

        .sidebar.collapsed .menu-item {
            justify-content: center;
            padding: 0.625rem;
        }

        .sidebar.collapsed .menu-icon {
            margin: 0;
        }

        /* Main Content Spacing */
        .main-content {
            transition: all 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .font-cinzel-decorative {
            font-family: 'Cinzel Decorative', cursive;
            font-weight: 700;
            letter-spacing: 2px;
            color: #1a1a1a;
        }
        
        /* Hamburger button mobile */
        .hamburger-btn {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
        }
        
        /* Close button di sidebar mobile */
        .sidebar-close-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            z-index: 10;
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            background: rgba(0, 0, 0, 0.05);
            color: #6b7280;
        }
        
        @media (min-width: 1024px) {
            .sidebar-close-btn {
                display: none;
            }
        }
        
        /* Footer Styling */
        .main-footer {
            background-color: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 1rem 0;
            margin-top: auto;
        }

        /* ===== SUB MENU - IMPROVED ===== */
        .menu-group {
            margin-bottom: 0.25rem;
        }

        /* Parent menu dengan submenu */
        .menu-parent {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.625rem 1rem;
            color: #6b7280;
            transition: all 0.15s ease;
            position: relative;
            font-size: 0.875rem;
            font-weight: 500;
            margin: 0.125rem 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            background: transparent;
            border: none;
            width: calc(100% - 1rem);
            text-align: left;
        }

        .menu-parent:hover {
            background-color: #f9fafb;
            color: #111827;
        }

        .menu-parent.active {
            background-color: #eff6ff;
            color: #2563eb;
        }

        /* Submenu container */
        .submenu-container {
            margin-top: 0.25rem;
            margin-bottom: 0.25rem;
            overflow: hidden;
        }

        /* Individual submenu items */
        .submenu-item {
            display: flex;
            align-items: center;
            padding: 0.5rem 1rem;
            padding-left: 3rem; /* Indent untuk submenu */
            font-size: 0.8125rem;
            color: #6b7280;
            text-decoration: none;
            transition: all 0.15s ease;
            position: relative;
        }

        /* Line connector untuk submenu */
        .submenu-item::before {
            content: '';
            position: absolute;
            left: 1.75rem;
            top: 50%;
            width: 0.5rem;
            height: 1px;
            background-color: #d1d5db;
        }

        .submenu-item:hover {
            background-color: #f9fafb;
            color: #111827;
        }

        .submenu-item.active-sub {
            background-color: #dbeafe;
            color: #2563eb;
            font-weight: 600;
        }

        .submenu-item.active-sub::before {
            background-color: #2563eb;
        }

        /* Icon di submenu */
        .submenu-item i {
            width: 1rem;
            font-size: 0.75rem;
            margin-right: 0.5rem;
        }

        /* Chevron rotation */
        .chevron-icon {
            transition: transform 0.2s ease;
            font-size: 0.75rem;
            color: #9ca3af;
        }

        .chevron-icon.rotated {
            transform: rotate(180deg);
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">

    <div x-data="{
        sidebarOpen: window.innerWidth > 1024,
        activeMenu: 'dashboard',
        currentPath: window.location.pathname,
        openPermintaan: false,
        openPeminjaman: false,
        touchStartX: 0,
        touchEndX: 0,
        
        init() {
            const path = window.location.pathname;
            this.currentPath = path;

            // Reset dulu
            this.openPermintaan = false;
            this.openPeminjaman = false;

            // Urutan pengecekan dari yang paling spesifik ke umum
            if (path.includes('/admin/dashboard')) {
                this.activeMenu = 'dashboard';
                
            } else if (path.includes('/admin/barang')) {
                this.activeMenu = 'data-barang';
                
            } else if (path.includes('/admin/kendaraan')) {
                this.activeMenu = 'data-kendaraan';

            } else if (path.includes('/admin/rekap-peminjaman')) {
                // Cek rekap peminjaman SEBELUM peminjaman umum
                this.activeMenu = 'peminjaman';
                this.openPeminjaman = true;

            } else if (path.includes('/admin/riwayat') || path.includes('/admin/rekap')) {
                // Riwayat & Rekap untuk Permintaan Barang
                this.activeMenu = 'permintaan';
                this.openPermintaan = true;

            } else if (path.includes('/admin/permintaan')) {
                this.activeMenu = 'permintaan';
                this.openPermintaan = true;

            } else if (path.includes('/admin/peminjaman')) {
                this.activeMenu = 'peminjaman';
                this.openPeminjaman = true;

            } else if (path.includes('/admin/pegawai')) {
                this.activeMenu = 'pegawai';
            }

            this.setupSwipeDetection();
        },
        
        setupSwipeDetection() {
            const mainContent = document.querySelector('.main-content');
            if (!mainContent) return;
            
            mainContent.addEventListener('touchstart', (e) => {
                this.touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            
            mainContent.addEventListener('touchend', (e) => {
                this.touchEndX = e.changedTouches[0].screenX;
                this.handleSwipe();
            }, { passive: true });
        },
        
        handleSwipe() {
            if (window.innerWidth >= 1024) return;
            
            const swipeThreshold = 50;
            const swipeDistance = this.touchEndX - this.touchStartX;
            
            if (swipeDistance > swipeThreshold && !this.sidebarOpen) {
                this.sidebarOpen = true;
            } else if (swipeDistance < -swipeThreshold && this.sidebarOpen) {
                this.sidebarOpen = false;
            }
        },
        
        closeSidebarMobile() {
            if (window.innerWidth < 1024) {
                this.sidebarOpen = false;
            }
        }
    }" class="flex min-h-screen" @resize.window="sidebarOpen = window.innerWidth > 1024">

        <!-- Overlay untuk mobile -->
        <div class="sidebar-overlay" 
             :class="sidebarOpen && window.innerWidth < 1024 ? 'show' : ''"
             @click="sidebarOpen = false"></div>

        <!-- MODERN SIDEBAR -->
        <aside class="sidebar fixed h-full z-30 flex flex-col"
            :class="[
                sidebarOpen ? 'lg:w-64 w-[280px]' : 'lg:w-20 w-0',
                sidebarOpen && window.innerWidth < 1024 ? 'open' : ''
            ]"
            style="top: 0; left: 0; bottom: 0;">

            <!-- Close Button untuk Mobile -->
            <button @click="sidebarOpen = false"
                class="sidebar-close-btn lg:hidden"
                aria-label="Tutup menu">
                <i class="fas fa-times text-lg"></i>
            </button>

            <!-- Logo Area -->
            <div class="logo-container">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2" x-show="sidebarOpen" x-transition>
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/icon.png') }}"
                                alt="icon"
                                class="w-5 h-5 object-contain">
                        </div>
                        <h1 class="text-white font-bold text-lg">
                            <span class="font-cinzel-decorative">Simanten</span>
                        </h1>
                    </div>
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-colors duration-200 hidden lg:block">
                        <i class="fas fa-bars text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 overflow-y-auto sidebar-scroll py-2">
                
                <!-- Menu Section -->
                <div class="section-label" x-show="sidebarOpen" x-transition>
                    Menu Utama
                </div>

                <div class="space-y-0.5">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}"
                        @click="closeSidebarMobile()"
                        :class="activeMenu === 'dashboard' ? 'active' : ''"
                        class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-th-large"></i>
                        </div>
                        <span class="menu-text" x-show="sidebarOpen" x-transition>Dashboard</span>
                    </a>
                </div>

                <div class="space-y-0.5">
                    <!-- Data Barang -->
                    <a href="{{ route('admin.barang.daftarbarang') }}"
                        @click="closeSidebarMobile()"
                        :class="activeMenu === 'data-barang' ? 'active' : ''"
                        class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <span class="menu-text" x-show="sidebarOpen" x-transition>Data Barang</span>
                        <span class="menu-badge" x-show="sidebarOpen">{{ $countBarang }}</span>
                    </a>
                </div>
                
                <div class="space-y-0.5">
                <!-- Data Kendaraan -->
                <a href="{{ route('admin.kendaraan.index') }}"
                    @click="closeSidebarMobile()"
                    :class="activeMenu === 'data-kendaraan' ? 'active' : ''"
                    class="menu-item">

                    <div class="menu-icon">
                        <i class="fas fa-car"></i>
                    </div>

                    <span class="menu-text" x-show="sidebarOpen" x-transition>
                        Data Kendaraan
                    </span>
                </a>
            </div>


                <!-- Custom Section -->
                <div class="section-label" x-show="sidebarOpen" x-transition>
                    Manajemen
                </div>

                <div class="space-y-0.5">

                    <!-- ================= PERMINTAAN BARANG ================= -->
                    <div class="menu-group">
                        <button
                            @click="
                                    openPermintaan = !openPermintaan;
                                    openPeminjaman = false;
                                "
                            :class="activeMenu === 'permintaan' ? 'active' : ''"
                            class="menu-parent">
                            
                            <div class="flex items-center gap-3 flex-1">
                                <div class="menu-icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <span class="menu-text" x-show="sidebarOpen" x-transition>
                                    Permintaan Barang
                                </span>
                            </div>

                            <span class="notification-badge" x-show="sidebarOpen && {{ $countPermintaan }} > 0" x-transition>
                                {{ $countPermintaan }}
                            </span>

                            <i class="fas fa-chevron-down chevron-icon"
                               :class="openPermintaan ? 'rotated' : ''"
                               x-show="sidebarOpen"></i>
                        </button>

                        <!-- Submenu -->
                        <div class="submenu-container" 
                             x-show="openPermintaan && sidebarOpen" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             style="display: none;">
                            
                            <a href="{{ route('admin.permintaan.index') }}"
                               @click="closeSidebarMobile()"
                               :class="currentPath.includes('/admin/permintaan') && !currentPath.includes('/riwayat') && !currentPath.includes('/rekap') ? 'active-sub' : ''"
                               class="submenu-item">
                                <i class="fas fa-inbox"></i>
                                <span>Permintaan Masuk</span>
                            </a>

                            <a href="{{ route('admin.riwayat.index') }}"
                               @click="closeSidebarMobile()"
                               :class="currentPath.includes('/riwayat') ? 'active-sub' : ''"
                               class="submenu-item">
                                <i class="fas fa-history"></i>
                                <span>Riwayat Permintaan Barang</span>
                            </a>

                            <a href="{{ route('admin.rekap.index') }}"
                               @click="closeSidebarMobile()"
                               :class="currentPath.includes('/rekap') && !currentPath.includes('/rekap-peminjaman') ? 'active-sub' : ''"
                               class="submenu-item">
                                <i class="fas fa-file-alt"></i>
                                <span>Rekap Laporan</span>
                            </a>
                        </div>
                    </div>

                    <!-- ================= PEMINJAMAN KENDARAAN ================= -->
                    <div class="menu-group">
                        <button
                            @click="
                                    openPeminjaman = !openPeminjaman;
                                    openPermintaan = false;
                                "
                            :class="activeMenu === 'peminjaman' ? 'active' : ''"
                            class="menu-parent">
                            
                            <div class="flex items-center gap-3 flex-1">
                                <div class="menu-icon">
                                    <i class="fas fa-car"></i>
                                </div>
                                <span class="menu-text" x-show="sidebarOpen" x-transition>
                                    Peminjaman Kendaraan
                                </span>
                            </div>

                            <i class="fas fa-chevron-down chevron-icon"
                               :class="openPeminjaman ? 'rotated' : ''"
                               x-show="sidebarOpen"></i>
                        </button>

                        <!-- Submenu -->
                        <div class="submenu-container" 
                             x-show="openPeminjaman && sidebarOpen" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             style="display: none;">
                            
                            <a href="{{ route('admin.peminjaman.index') }}"
                               @click="closeSidebarMobile()"
                               :class="currentPath.includes('/admin/peminjaman') && !currentPath.includes('/riwayat') && !currentPath.includes('/rekap-peminjaman') ? 'active-sub' : ''"
                               class="submenu-item">
                                <i class="fas fa-inbox"></i>
                                <span>Pengajuan Masuk</span>
                            </a>

                            <a href="{{ route('admin.peminjaman.riwayat') }}"
                                @click="closeSidebarMobile()"
                                :class="currentPath.includes('/peminjaman/riwayat') ? 'active-sub' : ''"
                                class="submenu-item">
                                    <i class="fas fa-history"></i>
                                    <span>Riwayat Peminjaman Kendaraan</span>
                            </a>

                            <a href="{{ route('admin.rekap-peminjaman.index') }}"
                               @click="closeSidebarMobile()"
                               :class="currentPath.includes('/rekap-peminjaman') ? 'active-sub' : ''"
                               class="submenu-item">
                                <i class="fas fa-file-alt"></i>
                                <span>Rekap Peminjaman</span>
                            </a>
                        </div>
                    </div>

                    <!-- ================= MANAJEMEN PEGAWAI ================= -->
                    <a href="{{ route('admin.pegawai.index') }}"
                       @click="closeSidebarMobile()"
                       :class="activeMenu === 'pegawai' ? 'active' : ''"
                       class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="menu-text" x-show="sidebarOpen" x-transition>
                            Manajemen Pegawai
                        </span>
                    </a>

                </div>
            </nav>

            <!-- Logout Area -->
            <div class="border-t border-gray-100 py-2">
                <form action="{{ route('admin.logout') }}" method="POST" id="logout-form">
                    @csrf
                    <button type="button" onclick="confirmLogout()"
                        class="logout-btn">
                        <div class="menu-icon">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        <span class="menu-text" x-show="sidebarOpen" x-transition>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main :class="[
            sidebarOpen && window.innerWidth >= 1024 ? 'lg:ml-64' : 'lg:ml-20',
            sidebarOpen && window.innerWidth < 1024 ? 'ml-0' : 'ml-0'
        ]"
            class="main-content flex-1 w-full transition-all duration-300">

            <!-- Top Navigation -->
            <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
                <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-4">
                    <div class="flex items-center gap-3 flex-1">
                        <!-- Mobile Sidebar Toggle -->
                        <button @click="sidebarOpen = !sidebarOpen"
                            class="hamburger-btn lg:hidden text-gray-600 hover:text-blue-600 hover:bg-gray-100 transition-colors duration-200">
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
                        <!-- Quick Actions -->
                        <div class="flex space-x-2">
                            <!-- Modal Tambah Barang -->
                            <div x-data="{ open: false }">
                                <button @click="open = true"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 sm:px-4 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium flex items-center shadow-md hover:shadow-lg text-sm sm:text-base">
                                    <i class="fas fa-plus mr-1 sm:mr-2"></i>
                                    <span class="hidden sm:inline">Tambah Barang</span>
                                    <span class="inline sm:hidden">Tambah</span>
                                </button>

                                <!-- Modal Overlay -->
                                <div x-show="open" 
                                    @click="open = false"
                                    class="fixed inset-0 bg-black bg-opacity-40 z-40 transition-opacity duration-300"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0"
                                    x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0">
                                </div>

                                <!-- Modal Content -->
                                <div x-show="open"
                                    class="fixed inset-0 z-50 overflow-y-auto"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    style="display: none;">
                                    
                                    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                                        <!-- Background overlay -->
                                        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                                            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                                        </div>

                                        <!-- Modal panel -->
                                        <div class="inline-block w-full max-w-lg p-4 sm:p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl relative">
                                            <!-- Header -->
                                            <div class="flex items-center justify-between mb-4 pb-3 border-b">
                                                <h3 class="text-lg sm:text-xl font-semibold text-gray-900">
                                                    <i class="fas fa-plus-circle mr-2 text-blue-600"></i>
                                                    Tambah Barang Baru
                                                </h3>
                                                <button @click="open = false" 
                                                        class="text-gray-400 hover:text-gray-500 transition-colors">
                                                    <i class="fas fa-times text-lg"></i>
                                                </button>
                                            </div>

                                            <form action="{{ route('admin.barang.store') }}" method="POST">
                                                @csrf

                                                <div class="space-y-4">
                                                    <!-- Kode Barang -->
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                                            Kode Barang <span class="text-red-500">*</span>
                                                        </label>
                                                        <input type="text" 
                                                            name="kode_barang" 
                                                            required
                                                            placeholder="Masukkan kode barang"
                                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                                                    </div>

                                                    <!-- Nama Barang -->
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                                            Nama Barang <span class="text-red-500">*</span>
                                                        </label>
                                                        <input type="text" 
                                                            name="nama_barang" 
                                                            required
                                                            placeholder="Masukkan nama barang"
                                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                                                    </div>

                                                    <!-- Satuan -->
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                                            Satuan <span class="text-red-500">*</span>
                                                        </label>
                                                        <input type="text" 
                                                            name="satuan" 
                                                            required
                                                            placeholder="Contoh: Unit, Pcs, Buah"
                                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                                                    </div>

                                                    <!-- Stock -->
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                                            Stock Awal <span class="text-red-500">*</span>
                                                        </label>
                                                        <input type="number" 
                                                            name="stock" 
                                                            min="0"
                                                            required
                                                            placeholder="0"
                                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                                                    </div>

                                                    <!-- Status Barang -->
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                                            Status Barang <span class="text-red-500">*</span>
                                                        </label>
                                                        <select name="stat_barang" 
                                                                required
                                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white text-sm sm:text-base">
                                                            <option value="1">Aktif</option>
                                                            <option value="0">Tidak Aktif</option>
                                                        </select>
                                                    </div>

                                                    <!-- Kategori -->
                                                    <div>
                                                        <div class="flex items-center justify-between mb-1">
                                                            <label class="block text-sm font-medium text-gray-700">
                                                                Kategori <span class="text-red-500">*</span>
                                                            </label>
                                                            <button type="button"
                                                                    onclick="openKategoriModal()"
                                                                    class="text-xs sm:text-sm text-green-600 hover:text-green-700 font-medium flex items-center gap-1 transition-colors">
                                                                <i class="fas fa-plus-circle text-xs"></i>
                                                                Tambah Kategori
                                                            </button>
                                                        </div>
                                                        <select id="selectKategori" 
                                                                name="id_kategori" 
                                                                required
                                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white text-sm sm:text-base">
                                                            <option value="">Pilih Kategori</option>
                                                            @foreach ($kategori as $k)
                                                                <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Footer buttons -->
                                                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                                                    <button type="button" 
                                                            @click="open = false"
                                                            class="px-3 sm:px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                                                        Batal
                                                    </button>
                                                    <button type="submit"
                                                            class="px-3 sm:px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors duration-200 flex items-center gap-2">
                                                        <i class="fas fa-save"></i>
                                                        Simpan Barang
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- < -- End of Modal Content -->
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 sm:space-x-3 w-full sm:w-auto">
                    <!-- Quick Actions -->
                    <div class="flex space-x-2">
                        <!-- Modal Tambah Kendaraan -->
                        <div x-data="{ open: false }">
                            <button @click="open = true"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 sm:px-4 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium flex items-center shadow-md hover:shadow-lg text-sm sm:text-base">
                                <i class="fas fa-plus mr-1 sm:mr-2"></i>
                                <span class="hidden sm:inline">Tambah Kendaraan</span>
                                <span class="inline sm:hidden">Tambah</span>
                            </button>

                            <!-- Modal Overlay -->
                            <div x-show="open"
                                @click="open = false"
                                class="fixed inset-0 bg-black bg-opacity-40 z-40 transition-opacity duration-300"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-200"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0">
                            </div>

                            <!-- Modal Content -->
                            <div x-show="open"
                                class="fixed inset-0 z-50 overflow-y-auto"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-200"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                style="display: none;">

                                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                                    <!-- Background overlay -->
                                    <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                                        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                                    </div>

                                    <!-- Modal panel -->
                                    <div class="inline-block w-full max-w-lg p-4 sm:p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl relative">

                                        <!-- Header -->
                                        <div class="flex items-center justify-between mb-4 pb-3 border-b">
                                            <h3 class="text-lg sm:text-xl font-semibold text-gray-900">
                                                <i class="fas fa-plus-circle mr-2 text-blue-600"></i>
                                                Tambah Kendaraan Baru
                                            </h3>
                                            <button @click="open = false"
                                                    class="text-gray-400 hover:text-gray-500 transition-colors">
                                                <i class="fas fa-times text-lg"></i>
                                            </button>
                                        </div>

                                        <form action="{{ route('admin.kendaraan.store') }}" method="POST">
                                            @csrf

                                            <div class="space-y-4">

                                                <!-- Nama Kendaraan -->
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Nama Kendaraan <span class="text-red-500">*</span>
                                                    </label>
                                                    <input type="text"
                                                        name="nama_kendaraan"
                                                        required
                                                        placeholder="Contoh: Toyota Avanza"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                                                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors
                                                                text-sm sm:text-base">
                                                </div>

                                                <!-- Plat Nomor -->
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Plat Nomor <span class="text-red-500">*</span>
                                                    </label>
                                                    <input type="text"
                                                        name="plat_nomor"
                                                        required
                                                        placeholder="Contoh: B 1234 ABC"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                                                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors
                                                                text-sm sm:text-base">
                                                </div>

                                                <!-- Jenis Kendaraan -->
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Jenis Kendaraan <span class="text-red-500">*</span>
                                                    </label>
                                                    <select name="id_jenis"
                                                            required
                                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg
                                                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors
                                                                bg-white text-sm sm:text-base">
                                                        <option value="">Pilih Jenis Kendaraan</option>
                                                        @isset($jenisKendaraan)
                                                            @foreach ($jenisKendaraan as $jenis)
                                                                <option value="{{ $jenis->id_jenis }}">
                                                                    {{ strtoupper($jenis->nama_jenis) }}
                                                                </option>
                                                            @endforeach
                                                        @else
                                                            <!-- Fallback jika variabel tidak tersedia -->
                                                            <option value="1">MOBIL</option>
                                                            <option value="2">MOTOR</option>
                                                        @endisset
                                                    </select>
                                                </div>

                                                <!-- Status Kendaraan -->
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Status Kendaraan <span class="text-red-500">*</span>
                                                    </label>
                                                    <select name="status"
                                                            required
                                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg
                                                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors
                                                                bg-white text-sm sm:text-base">
                                                        <option value="1">Aktif</option>
                                                        <option value="0">Tidak Aktif</option>
                                                    </select>
                                                </div>

                                            </div>

                                            <!-- Footer buttons -->
                                            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                                                <button type="button"
                                                        @click="open = false"
                                                        class="px-3 sm:px-4 py-2 text-sm font-medium text-gray-700
                                                            bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                                                    Batal
                                                </button>
                                                <button type="submit"
                                                        class="px-3 sm:px-4 py-2 text-sm font-medium text-white
                                                            bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors duration-200
                                                            flex items-center gap-2">
                                                    <i class="fas fa-save"></i>
                                                    Simpan Kendaraan
                                                </button>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1">
                <div class="p-4 sm:p-6 lg:p-8">
                    <!-- Breadcrumb -->
                    <div class="mb-6">
                        <nav class="flex" aria-label="Breadcrumb">
                            <ol class="inline-flex items-center space-x-2 text-sm">
                                <li class="inline-flex items-center">
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                        <i class="fas fa-home mr-2"></i>Dashboard
                                    </a>
                                </li>
                                @yield('breadcrumb')
                            </ol>
                        </nav>
                    </div>

                    <!-- Main Content -->
                    <div class="space-y-6 sm:space-y-8">
                        @yield('main-content')
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="main-footer">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="py-3 text-center text-gray-500 text-sm">
                        &copy; {{ date('Y') }} SIMANTEN - Sistem Informasi Manajemen BMN Terintegrasi.
                    </div>
                </div>
            </footer>
        </main>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('scripts')
    @yield('chart-script')

    <!-- Modal Kategori -->
    <div id="modalKategori" 
         class="fixed inset-0 bg-black bg-opacity-40 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-sm rounded-lg shadow-lg p-4 sm:p-6">
            <h2 class="text-lg font-bold mb-4">Tambah Kategori</h2>
            <div class="mb-3">
                <label class="block font-medium">Nama Kategori</label>
                <input id="namaKategori" type="text" class="w-full border rounded px-3 py-2 text-sm sm:text-base">
            </div>
            <p id="errorKategori" class="text-red-600 text-sm hidden"></p>
            <div class="flex justify-end space-x-2 mt-4">
                <button onclick="closeKategoriModal()" class="px-3 sm:px-4 py-2 border rounded text-sm">Batal</button>
                <button onclick="simpanKategori()" class="px-3 sm:px-4 py-2 bg-green-600 text-white rounded text-sm">Simpan</button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function openKategoriModal() {
            document.getElementById('modalKategori').classList.remove('hidden');
        }

        function closeKategoriModal() {
            document.getElementById('modalKategori').classList.add('hidden');
        }

        function simpanKategori() {
            let namaKategori = document.getElementById('namaKategori').value;

            $.ajax({
                url: "{{ route('admin.barang.ajaxStore') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    nama_kategori: namaKategori
                },
                success: function(res) {
                    $("#selectKategori").append(
                        `<option value="${res.id_kategori}" selected>${res.nama_kategori}</option>`
                    );
                    document.getElementById('namaKategori').value = "";
                    closeKategoriModal();
                },
                error: function() {
                    document.getElementById('errorKategori').classList.remove("hidden");
                    document.getElementById('errorKategori').innerText = "Gagal menambahkan kategori.";
                }
            });
        }
    </script>
    
</body>

</html>