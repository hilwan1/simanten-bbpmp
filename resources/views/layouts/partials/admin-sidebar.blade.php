<!-- Mobile sidebar overlay -->
<div class="sidebar-overlay"
     :class="sidebarOpen && window.innerWidth < 1024 ? 'show' : ''"
     @click="sidebarOpen = false"></div>

<aside class="sidebar fixed h-full z-30 flex flex-col"
    :class="[
        sidebarOpen ? 'lg:w-64 w-[280px]' : 'lg:w-20 w-0',
        !sidebarOpen && window.innerWidth >= 1024 ? 'collapsed' : '',
        sidebarOpen && window.innerWidth < 1024 ? 'open' : ''
    ]"
    style="top: 0; left: 0; bottom: 0;">

    <button @click="sidebarOpen = false"
        class="sidebar-close-btn lg:hidden"
        aria-label="Tutup menu">
        <i class="fas fa-times text-lg"></i>
    </button>

    <div class="logo-container">
        <div class="flex items-center" :class="sidebarOpen ? 'justify-between' : 'justify-center'">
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
                class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-colors duration-200 hidden lg:block"
                aria-label="Toggle sidebar">
                <i class="fas fa-bars text-sm"></i>
            </button>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto sidebar-scroll py-2">
        <div class="section-label" x-show="sidebarOpen" x-transition>
            Menu Utama
        </div>

        <div class="space-y-0.5">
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
            <a href="{{ route('admin.kendaraan.index') }}"
                @click="closeSidebarMobile()"
                :class="activeMenu === 'data-kendaraan' ? 'active' : ''"
                class="menu-item">
                <div class="menu-icon">
                    <i class="fas fa-car"></i>
                </div>
                <span class="menu-text" x-show="sidebarOpen" x-transition>Data Kendaraan</span>
                <span class="menu-badge" x-show="sidebarOpen">{{ $countKendaraan }}</span>
            </a>
        </div>

        <div class="section-label" x-show="sidebarOpen" x-transition>
            Manajemen
        </div>

        <div class="space-y-0.5">
            <div class="menu-group">
                <button
                    @click="openPermintaan = !openPermintaan; openPeminjaman = false;"
                    :class="activeMenu === 'permintaan' ? 'active' : ''"
                    class="menu-parent">
                    <div class="flex items-center min-w-0 flex-1">
                        <div class="menu-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <span class="menu-text" x-show="sidebarOpen" x-transition>Permintaan Barang</span>
                    </div>

                    <span class="notification-badge" x-show="sidebarOpen && {{ $countPermintaan }} > 0" x-transition>
                        {{ $countPermintaan }}
                    </span>

                    <i class="fas fa-chevron-down chevron-icon flex-shrink-0"
                       :class="openPermintaan ? 'rotated' : ''"
                       x-show="sidebarOpen"></i>
                </button>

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
                        <span>Riwayat Permintaan</span>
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

            <div class="menu-group">
                <button
                    @click="openPeminjaman = !openPeminjaman; openPermintaan = false;"
                    :class="activeMenu === 'peminjaman' ? 'active' : ''"
                    class="menu-parent">
                    <div class="flex items-center min-w-0 flex-1">
                        <div class="menu-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <span class="menu-text" x-show="sidebarOpen" x-transition>Peminjaman Kendaraan</span>
                    </div>

                    <i class="fas fa-chevron-down chevron-icon flex-shrink-0"
                       :class="openPeminjaman ? 'rotated' : ''"
                       x-show="sidebarOpen"></i>
                </button>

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
                        <span>Riwayat Peminjaman</span>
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

            <a href="{{ route('admin.akun.index') }}"
               @click="closeSidebarMobile()"
               :class="activeMenu === 'akun' ? 'active' : ''"
               class="menu-item">
                <div class="menu-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <span class="menu-text" x-show="sidebarOpen" x-transition>
                    Akun Admin
                </span>
            </a>
        </div>
    </nav>

    <div class="border-t border-gray-100 py-2">
        <a href="{{ route('home', ['mode' => 'public']) }}"
           @click="closeSidebarMobile()"
           class="menu-item"
           title="Lihat Website">
            <div class="menu-icon">
                <i class="fas fa-globe"></i>
            </div>
            <span class="menu-text" x-show="sidebarOpen" x-transition>Lihat Website</span>
        </a>

        <form action="{{ route('admin.logout') }}" method="POST" id="logout-form">
            @csrf
            <button type="button" onclick="confirmLogout()" class="logout-btn">
                <div class="menu-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <span class="menu-text" x-show="sidebarOpen" x-transition>Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>
