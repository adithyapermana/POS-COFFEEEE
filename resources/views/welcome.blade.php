<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coffee Shop POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        coffee: {
                            50: '#fdf8f3',
                            100: '#f9ebe0',
                            200: '#f3d5bc',
                            300: '#e6b88a',
                            400: '#d4935a',
                            500: '#c17a3e',
                            600: '#a65d2e',
                            700: '#8b4926',
                            800: '#6f3a20',
                            900: '#5a2f1a',
                        },
                        cream: '#fefcf9',
                    },
                    fontFamily: {
                        'display': ['Playfair Display', 'serif'],
                        'body': ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-coffee-100 via-cream to-coffee-50 min-h-screen">
    
    <!-- Navigation -->
    <nav class="w-full py-4 px-6 lg:px-12">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-coffee-700 rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-cream" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M2,21V19H20V21H2M20,8V5H18V8H20M20,3A2,2 0 0,1 22,5V8A2,2 0 0,1 20,10H18V13A4,4 0 0,1 14,17H8A4,4 0 0,1 4,13V3H20M16,5H6V13A2,2 0 0,0 8,15H14A2,2 0 0,0 16,13V5Z"/>
                    </svg>
                </div>
                <span class="font-display text-2xl font-bold text-coffee-800">Coffee Shop</span>
            </div>
            
            @if (Route::has('login'))
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/pos') }}" class="px-5 py-2.5 bg-coffee-700 text-white rounded-xl font-medium hover:bg-coffee-800 transition-all shadow-md hover:shadow-lg">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 text-coffee-700 hover:text-coffee-800 font-medium transition-colors">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-coffee-700 text-white rounded-xl font-medium hover:bg-coffee-800 transition-all shadow-md hover:shadow-lg">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="max-w-6xl mx-auto px-6 lg:px-12 py-12 lg:py-24">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left Content -->
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center gap-2 bg-coffee-200/50 text-coffee-700 px-4 py-2 rounded-full text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-coffee-500 rounded-full animate-pulse"></span>
                    Point of Sale System
                </div>
                
                <h1 class="font-display text-4xl lg:text-6xl font-bold text-coffee-900 leading-tight mb-6">
                    Kelola Cafe Anda dengan <span class="text-coffee-600">Mudah</span>
                </h1>
                
                <p class="text-coffee-600 text-lg mb-8 leading-relaxed">
                    Sistem kasir modern yang membantu Anda mengelola pesanan, stok produk, dan riwayat transaksi dengan efisien dan profesional.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    @auth
                        <a href="{{ url('/pos') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-coffee-600 to-coffee-700 text-white rounded-2xl font-semibold hover:from-coffee-700 hover:to-coffee-800 transition-all shadow-lg shadow-coffee-200 hover:shadow-xl hover:shadow-coffee-300 transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                            Buka Kasir
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-coffee-600 to-coffee-700 text-white rounded-2xl font-semibold hover:from-coffee-700 hover:to-coffee-800 transition-all shadow-lg shadow-coffee-200 hover:shadow-xl hover:shadow-coffee-300 transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                            Mulai Sekarang
                        </a>
                    @endauth
                    
                    <a href="#features" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-coffee-700 rounded-2xl font-semibold border-2 border-coffee-200 hover:border-coffee-300 hover:bg-coffee-50 transition-all">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            
            <!-- Right Content - Illustration -->
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-br from-coffee-300/30 to-coffee-500/20 rounded-3xl blur-3xl"></div>
                <div class="relative bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-2xl border border-coffee-100">
                    <!-- POS Preview Card -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 pb-4 border-b border-coffee-100">
                            <div class="w-10 h-10 bg-coffee-100 rounded-xl flex items-center justify-center">
                                <span class="text-xl">☕</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-coffee-800">Coffee Shop POS</h3>
                                <p class="text-sm text-coffee-500">Sistem Kasir Modern</p>
                            </div>
                        </div>
                        
                        <!-- Sample Menu Items -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-coffee-50 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <span class="text-2xl">☕</span>
                                    <div>
                                        <p class="font-medium text-coffee-800 text-sm">Cappuccino</p>
                                        <p class="text-xs text-coffee-500">Rp 25.000</p>
                                    </div>
                                </div>
                                <span class="bg-coffee-200 text-coffee-700 px-2 py-1 rounded-lg text-xs font-medium">x2</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-coffee-50 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <span class="text-2xl">🥐</span>
                                    <div>
                                        <p class="font-medium text-coffee-800 text-sm">Croissant</p>
                                        <p class="text-xs text-coffee-500">Rp 18.000</p>
                                    </div>
                                </div>
                                <span class="bg-coffee-200 text-coffee-700 px-2 py-1 rounded-lg text-xs font-medium">x1</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-coffee-50 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <span class="text-2xl">🍰</span>
                                    <div>
                                        <p class="font-medium text-coffee-800 text-sm">Cheesecake</p>
                                        <p class="text-xs text-coffee-500">Rp 32.000</p>
                                    </div>
                                </div>
                                <span class="bg-coffee-200 text-coffee-700 px-2 py-1 rounded-lg text-xs font-medium">x1</span>
                            </div>
                        </div>
                        
                        <!-- Total -->
                        <div class="pt-4 border-t border-coffee-100">
                            <div class="flex items-center justify-between">
                                <span class="text-coffee-600 font-medium">Total</span>
                                <span class="text-xl font-bold text-coffee-800">Rp 100.000</span>
                            </div>
                            <button class="w-full mt-4 py-3 bg-gradient-to-r from-coffee-600 to-coffee-700 text-white rounded-xl font-semibold">
                                Bayar Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="bg-white/50 py-20">
        <div class="max-w-6xl mx-auto px-6 lg:px-12">
            <div class="text-center mb-16">
                <h2 class="font-display text-3xl lg:text-4xl font-bold text-coffee-800 mb-4">Fitur Lengkap</h2>
                <p class="text-coffee-600 max-w-2xl mx-auto">Semua yang Anda butuhkan untuk mengelola cafe dalam satu aplikasi</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-coffee-100 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-coffee-100 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-coffee-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-coffee-800 mb-2">Kasir Cepat</h3>
                    <p class="text-coffee-600 text-sm leading-relaxed">Proses pesanan dengan cepat dan mudah. Antarmuka yang intuitif untuk pelayanan optimal.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-coffee-100 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-coffee-100 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-coffee-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-coffee-800 mb-2">Kelola Stok</h3>
                    <p class="text-coffee-600 text-sm leading-relaxed">Pantau stok produk secara real-time. Notifikasi otomatis saat stok menipis.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-coffee-100 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-coffee-100 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-coffee-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-coffee-800 mb-2">Laporan Transaksi</h3>
                    <p class="text-coffee-600 text-sm leading-relaxed">Riwayat transaksi lengkap dengan detail. Filter dan cari dengan mudah.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-8 border-t border-coffee-200">
        <div class="max-w-6xl mx-auto px-6 lg:px-12 text-center">
            <p class="text-coffee-500 text-sm">© 2025 Coffee Shop POS. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
