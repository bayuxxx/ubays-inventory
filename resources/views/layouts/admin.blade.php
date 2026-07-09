<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Ubays Inventory') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-50" x-data="{ sidebarOpen: false }">

        <!-- Sidebar Overlay (mobile) -->
        <div x-show="sidebarOpen" x-cloak @@click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden">
        </div>

        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 shadow-sm transition-transform duration-300 -translate-x-full lg:translate-x-0"
            :class="{ 'translate-x-0': sidebarOpen }">

            <!-- Logo -->
            <div class="flex items-center justify-between h-16 px-6 border-b border-gray-200">
                <a href="{{ route('dashboard') }}" class="text-lg font-bold text-blue-600">
                    <i class="bi bi-box-seam me-2"></i> {{ config('app.name') }}
                </a>
                <button @@click="sidebarOpen = false" class="text-gray-500 lg:hidden hover:text-gray-700">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="px-4 py-4 space-y-1">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('dashboard') ? 'text-blue-700 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                    <i class="bi bi-speedometer2 me-3 text-lg"></i>
                    Dashboard
                </a>
                <a href="{{ route('kategori.index') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('kategori.*') ? 'text-blue-700 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                    <i class="bi bi-tags me-3 text-lg"></i>
                    Kategori
                </a>
                <a href="{{ route('supplier.index') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('supplier.*') ? 'text-blue-700 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                    <i class="bi bi-truck me-3 text-lg"></i>
                    Supplier
                </a>
                <a href="{{ route('barang.index') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('barang.*') ? 'text-blue-700 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                    <i class="bi bi-box me-3 text-lg"></i>
                    Barang
                </a>
                <a href="{{ route('transaksi.index') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('transaksi.*') ? 'text-blue-700 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                    <i class="bi bi-arrow-left-right me-3 text-lg"></i>
                    Transaksi
                </a>

                <hr class="my-4 border-gray-200">

                <a href="{{ route('profile.edit') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('profile.*') ? 'text-blue-700 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                    <i class="bi bi-person-circle me-3 text-lg"></i>
                    Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center w-full px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:text-gray-900 hover:bg-gray-100">
                        <i class="bi bi-box-arrow-right me-3 text-lg"></i>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 lg:pl-64">
            <!-- Navbar -->
            <header class="bg-white border-b border-gray-200 shadow-sm">
                <div class="flex items-center justify-between h-16 px-4 sm:px-6">
                    <button @@click="sidebarOpen = !sidebarOpen" class="text-gray-500 lg:hidden hover:text-gray-700">
                        <i class="text-2xl bi bi-list"></i>
                    </button>

                    <div class="flex items-center ml-auto space-x-4">
                        <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:text-gray-900 hover:bg-gray-200">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="px-4 py-3 mb-4 text-sm text-green-700 bg-green-100 border border-green-200 rounded-lg" role="alert">
                        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="px-4 py-3 mb-4 text-sm text-red-700 bg-red-100 border border-red-200 rounded-lg" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="px-4 py-3 mb-4 text-sm text-red-700 bg-red-100 border border-red-200 rounded-lg" role="alert">
                        <ul class="mb-0 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="px-4 py-4 text-sm text-center text-gray-500 bg-white border-t border-gray-200 sm:px-6">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
