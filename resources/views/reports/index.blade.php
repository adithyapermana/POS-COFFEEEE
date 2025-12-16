<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan Keuangan - Saji Kopi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                            900: '#5a2f1a'
                        },
                        cream: '#fefcf9'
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
        body {
            font-family: 'Poppins', sans-serif;
        }
        .font-display {
            font-family: 'Playfair Display', serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(166, 93, 46, 0.1);
        }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-gradient-to-br from-coffee-50 via-cream to-coffee-100 min-h-screen">
    <div x-data="reportManager()">
        <!-- Header -->
        <nav class="glass-card sticky top-0 z-40 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-coffee-600 to-coffee-800 rounded-xl flex items-center justify-center shadow-lg">
                            <span class="text-white text-xl">☕</span>
                        </div>
                        <div>
                            <span class="font-display text-xl font-bold text-coffee-800">Saji Kopi</span>
                            <p class="text-xs text-coffee-600">Laporan Keuangan</p>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="hidden md:flex items-center space-x-2">
                        <a href="{{ route('products.manage') }}"
                            class="px-4 py-2 rounded-xl text-coffee-700 hover:bg-coffee-100 transition-all duration-200 font-medium">
                            📦 Produk
                        </a>
                        <a href="{{ route('orders.history') }}"
                            class="px-4 py-2 rounded-xl text-coffee-700 hover:bg-coffee-100 transition-all duration-200 font-medium">
                            📋 Riwayat
                        </a>
                        <a href="{{ route('reports.index') }}"
                            class="px-4 py-2 rounded-xl bg-coffee-600 text-white font-medium shadow-md">
                            📊 Laporan
                        </a>
                    </div>

                    <!-- User Info -->
                    <div class="flex items-center space-x-4">
                        <div class="hidden sm:flex items-center space-x-2 bg-coffee-100 px-3 py-1.5 rounded-full">
                            <div class="w-7 h-7 bg-gradient-to-br from-coffee-500 to-coffee-700 rounded-full flex items-center justify-center">
                                <span class="text-white text-xs font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                            <div class="text-sm">
                                <span class="font-medium text-coffee-800">{{ Auth::user()->name }}</span>
                                <span class="ml-1 text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full">Admin</span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="p-2 text-coffee-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200"
                                title="Logout">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header Section -->
            <div class="glass-card rounded-2xl p-6 mb-6 shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center shadow-lg">
                            <span class="text-3xl">📊</span>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-coffee-800 font-display">Laporan Keuangan</h1>
                            <p class="text-coffee-600">Analisis pendapatan dan penjualan</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-coffee-600">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <!-- Pendapatan Hari Ini -->
                <div class="glass-card rounded-2xl p-5 shadow-lg">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow">
                            <span class="text-2xl">📅</span>
                        </div>
                        <div>
                            <p class="text-coffee-600 text-sm">Hari Ini</p>
                            <p class="text-xl font-bold text-coffee-800">Rp {{ number_format($ordersToday->sum('total_price'), 0, ',', '.') }}</p>
                            <p class="text-xs text-coffee-500">{{ $ordersToday->count() }} transaksi</p>
                        </div>
                    </div>
                </div>

                <!-- Pendapatan Minggu Ini -->
                <div class="glass-card rounded-2xl p-5 shadow-lg">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow">
                            <span class="text-2xl">📆</span>
                        </div>
                        <div>
                            <p class="text-coffee-600 text-sm">Minggu Ini</p>
                            <p class="text-xl font-bold text-coffee-800">Rp {{ number_format($ordersThisWeek->sum('total_price'), 0, ',', '.') }}</p>
                            <p class="text-xs text-coffee-500">{{ $ordersThisWeek->count() }} transaksi</p>
                        </div>
                    </div>
                </div>

                <!-- Pendapatan Bulan Ini -->
                <div class="glass-card rounded-2xl p-5 shadow-lg">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow">
                            <span class="text-2xl">💰</span>
                        </div>
                        <div>
                            <p class="text-coffee-600 text-sm">Bulan Ini</p>
                            <p class="text-xl font-bold text-green-600">Rp {{ number_format($ordersThisMonth->sum('total_price'), 0, ',', '.') }}</p>
                            <p class="text-xs text-coffee-500">{{ $ordersThisMonth->count() }} transaksi</p>
                        </div>
                    </div>
                </div>

                <!-- Total Pendapatan -->
                <div class="glass-card rounded-2xl p-5 shadow-lg">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-coffee-500 to-coffee-700 rounded-xl flex items-center justify-center shadow">
                            <span class="text-2xl">🏆</span>
                        </div>
                        <div>
                            <p class="text-coffee-600 text-sm">Total Keseluruhan</p>
                            <p class="text-xl font-bold text-coffee-800">Rp {{ number_format($allOrders->sum('total_price'), 0, ',', '.') }}</p>
                            <p class="text-xs text-coffee-500">{{ $allOrders->count() }} transaksi</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="glass-card rounded-2xl shadow-lg mb-8 overflow-hidden">
                <!-- Toggle Header -->
                <button @click="showCharts = !showCharts" 
                    class="w-full flex items-center justify-between p-5 bg-gradient-to-r from-coffee-600 to-coffee-700 text-white hover:from-coffee-700 hover:to-coffee-800 transition-all duration-300">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">📊</span>
                        <div class="text-left">
                            <h3 class="text-lg font-bold font-display">Grafik Pendapatan</h3>
                            <p class="text-sm text-coffee-200">Klik untuk <span x-text="showCharts ? 'sembunyikan' : 'tampilkan'"></span> grafik</p>
                        </div>
                    </div>
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center transition-transform duration-300" :class="{ 'rotate-180': showCharts }">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>
                
                <!-- Charts Content -->
                <div x-show="showCharts" 
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-4"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-4"
                    class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Daily Revenue Chart -->
                        <div class="bg-coffee-50/50 rounded-2xl p-5 border border-coffee-100">
                            <h3 class="text-lg font-bold text-coffee-800 mb-4 font-display flex items-center gap-2">
                                <span class="w-8 h-8 bg-coffee-600 rounded-lg flex items-center justify-center text-white text-sm">📈</span>
                                Pendapatan 7 Hari Terakhir
                            </h3>
                            <div class="h-64">
                                <canvas id="dailyChart"></canvas>
                            </div>
                        </div>

                        <!-- Monthly Revenue Chart -->
                        <div class="bg-coffee-50/50 rounded-2xl p-5 border border-coffee-100">
                            <h3 class="text-lg font-bold text-coffee-800 mb-4 font-display flex items-center gap-2">
                                <span class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center text-white text-sm">📊</span>
                                Pendapatan 6 Bulan Terakhir
                            </h3>
                            <div class="h-64">
                                <canvas id="monthlyChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top Products -->
                <div class="glass-card rounded-2xl p-6 shadow-lg">
                    <h3 class="text-lg font-bold text-coffee-800 mb-4 font-display">🏅 Produk Terlaris</h3>
                    <div class="space-y-4">
                        @forelse($topProducts as $index => $item)
                        <div class="flex items-center gap-4 p-3 bg-coffee-50 rounded-xl">
                            <div class="w-10 h-10 bg-gradient-to-br from-coffee-{{ $index === 0 ? '600' : ($index === 1 ? '500' : '400') }} to-coffee-{{ $index === 0 ? '800' : ($index === 1 ? '700' : '600') }} rounded-full flex items-center justify-center text-white font-bold shadow">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-coffee-800">{{ $item->product->name ?? 'Produk' }}</p>
                                <p class="text-sm text-coffee-500">{{ $item->total_qty }} terjual</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-green-600">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8 text-coffee-500">
                            <span class="text-4xl">📦</span>
                            <p class="mt-2">Belum ada data penjualan</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="glass-card rounded-2xl p-6 shadow-lg">
                    <h3 class="text-lg font-bold text-coffee-800 mb-4 font-display">🕐 Transaksi Terbaru Bulan Ini</h3>
                    <div class="space-y-3 max-h-80 overflow-y-auto">
                        @forelse($ordersThisMonth->take(10) as $order)
                        <div class="flex items-center justify-between p-3 bg-coffee-50 rounded-xl hover:bg-coffee-100 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-green-100 to-green-200 rounded-full flex items-center justify-center">
                                    <span class="text-green-600">✓</span>
                                </div>
                                <div>
                                    <p class="font-medium text-coffee-800">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                                    <p class="text-xs text-coffee-500">{{ $order->created_at->locale('id')->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-green-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                <p class="text-xs text-coffee-500">{{ $order->items->count() }} item</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8 text-coffee-500">
                            <span class="text-4xl">📋</span>
                            <p class="mt-2">Belum ada transaksi bulan ini</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="glass-card rounded-2xl p-6 mt-8 shadow-lg">
                <h3 class="text-lg font-bold text-coffee-800 mb-4 font-display">📋 Ringkasan Statistik</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center p-4 bg-blue-50 rounded-xl">
                        <p class="text-3xl font-bold text-blue-600">{{ $ordersToday->count() }}</p>
                        <p class="text-sm text-blue-700 mt-1">Transaksi Hari Ini</p>
                    </div>
                    <div class="text-center p-4 bg-purple-50 rounded-xl">
                        <p class="text-3xl font-bold text-purple-600">{{ $ordersThisWeek->count() }}</p>
                        <p class="text-sm text-purple-700 mt-1">Transaksi Minggu Ini</p>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded-xl">
                        <p class="text-3xl font-bold text-green-600">{{ $ordersThisMonth->count() }}</p>
                        <p class="text-sm text-green-700 mt-1">Transaksi Bulan Ini</p>
                    </div>
                    <div class="text-center p-4 bg-coffee-50 rounded-xl">
                        <p class="text-3xl font-bold text-coffee-600">{{ $allOrders->count() }}</p>
                        <p class="text-sm text-coffee-700 mt-1">Total Transaksi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function reportManager() {
            return {
                showCharts: true,
                
                init() {
                    this.$nextTick(() => {
                        this.initCharts();
                    });
                },

                initCharts() {
                    // Daily Chart
                    const dailyData = @json($dailyRevenue);
                    const dailyCtx = document.getElementById('dailyChart').getContext('2d');
                    new Chart(dailyCtx, {
                        type: 'bar',
                        data: {
                            labels: dailyData.map(d => d.date),
                            datasets: [{
                                label: 'Pendapatan',
                                data: dailyData.map(d => d.revenue),
                                backgroundColor: 'rgba(166, 93, 46, 0.8)',
                                borderColor: 'rgba(166, 93, 46, 1)',
                                borderWidth: 1,
                                borderRadius: 8,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                        }
                                    }
                                }
                            }
                        }
                    });

                    // Monthly Chart
                    const monthlyData = @json($monthlyRevenue);
                    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
                    new Chart(monthlyCtx, {
                        type: 'line',
                        data: {
                            labels: monthlyData.map(d => d.month),
                            datasets: [{
                                label: 'Pendapatan',
                                data: monthlyData.map(d => d.revenue),
                                borderColor: 'rgba(16, 185, 129, 1)',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: 'rgba(16, 185, 129, 1)',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointRadius: 6,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }
        }
    </script>
</body>

</html>
