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

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}">
    @stack('styles')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Load admin-layout.js before Alpine so createAdminLayoutState is registered before Alpine boots. -->
    <script src="{{ asset('js/admin-layout.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="bg-gray-50 min-h-screen">
    <div x-data="createAdminLayoutState()" class="flex min-h-screen" @resize.window="sidebarOpen = window.innerWidth > 1024">
        @include('layouts.partials.admin-sidebar')

        <main :class="[
            sidebarOpen && window.innerWidth >= 1024 ? 'lg:ml-64' : 'lg:ml-20',
            sidebarOpen && window.innerWidth < 1024 ? 'ml-0' : 'ml-0'
        ]" class="main-content flex-1 w-full transition-all duration-300">
            @include('layouts.partials.admin-header')

            <div class="flex-1">
                <div class="p-4 sm:p-6 lg:p-8">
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

                    <div class="space-y-6 sm:space-y-8">
                        @yield('main-content')
                    </div>
                </div>
            </div>

            <footer class="main-footer">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="py-3 text-center text-gray-500 text-sm">
                        &copy; {{ date('Y') }} SIMANTEN - Sistem Informasi Manajemen BMN Terintegrasi.
                    </div>
                </div>
            </footer>
        </main>
    </div>

    @include('layouts.partials.modal-kategori')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('scripts')
    @yield('chart-script')
</body>

</html>
