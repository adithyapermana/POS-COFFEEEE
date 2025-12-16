<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Transaksi - Saji Kopi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
    <div x-data="historyManager()">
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
                            <p class="text-xs text-coffee-600">Riwayat Transaksi</p>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="hidden md:flex items-center space-x-2">
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('products.manage') }}"
                            class="px-4 py-2 rounded-xl text-coffee-700 hover:bg-coffee-100 transition-all duration-200 font-medium">
                            📦 Produk
                        </a>
                        @else
                        <a href="{{ route('pos.index') }}"
                            class="px-4 py-2 rounded-xl text-coffee-700 hover:bg-coffee-100 transition-all duration-200 font-medium">
                            🛒 Kasir
                        </a>
                        @endif
                        <a href="{{ route('orders.history') }}"
                            class="px-4 py-2 rounded-xl bg-coffee-600 text-white font-medium shadow-md">
                            📋 Riwayat
                        </a>
                        {{-- Laporan Keuangan hidden
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('reports.index') }}"
                            class="px-4 py-2 rounded-xl text-coffee-700 hover:bg-coffee-100 transition-all duration-200 font-medium">
                            📊 Laporan
                        </a>
                        @endif
                        --}}
                    </div>

                    <!-- User Info -->
                    <div class="flex items-center space-x-4">
                        <div class="hidden sm:flex items-center space-x-2 bg-coffee-100 px-3 py-1.5 rounded-full">
                            <div class="w-7 h-7 bg-gradient-to-br from-coffee-500 to-coffee-700 rounded-full flex items-center justify-center">
                                <span class="text-white text-xs font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                            <div class="text-sm">
                                <span class="font-medium text-coffee-800">{{ Auth::user()->name }}</span>
                                @if(Auth::user()->role === 'admin')
                                <span class="ml-1 text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full">Admin</span>
                                @else
                                <span class="ml-1 text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Kasir</span>
                                @endif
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
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="glass-card rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-coffee-500 to-coffee-700 rounded-2xl flex items-center justify-center shadow-lg">
                            <span class="text-3xl">📋</span>
                        </div>
                        <div>
                            <p class="text-coffee-600 text-sm font-medium">Total Transaksi</p>
                            <p class="text-3xl font-bold text-coffee-800">{{ $orders->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="glass-card rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center shadow-lg">
                            <span class="text-3xl">💰</span>
                        </div>
                        <div>
                            <p class="text-coffee-600 text-sm font-medium">Total Pendapatan</p>
                            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($orders->sum('total_price'), 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="glass-card rounded-2xl p-4 mb-6 shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <!-- Search -->
                    <div class="relative flex-1 max-w-md">
                        <input type="text" x-model="searchQuery" @input="filterOrders()"
                            placeholder="Cari transaksi..."
                            class="w-full pl-10 pr-4 py-2.5 bg-coffee-50 border border-coffee-200 rounded-xl focus:ring-2 focus:ring-coffee-400 focus:border-transparent transition-all duration-200 placeholder-coffee-400">
                        <svg class="absolute left-3 top-3 w-5 h-5 text-coffee-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Date Filter -->
                        <input type="date" x-model="dateFilter" @change="filterOrders()"
                            class="px-4 py-2.5 bg-coffee-50 border border-coffee-200 rounded-xl focus:ring-2 focus:ring-coffee-400 text-sm">
                        
                        <!-- Quick Filters -->
                        <div class="hidden sm:flex items-center gap-2">
                            <button @click="setQuickFilter('today')"
                                :class="quickFilter === 'today' ? 'bg-coffee-600 text-white' : 'bg-coffee-100 text-coffee-700 hover:bg-coffee-200'"
                                class="px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                                Hari Ini
                            </button>
                            <button @click="setQuickFilter('week')"
                                :class="quickFilter === 'week' ? 'bg-coffee-600 text-white' : 'bg-coffee-100 text-coffee-700 hover:bg-coffee-200'"
                                class="px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                                Minggu Ini
                            </button>
                            <button @click="setQuickFilter('all')"
                                :class="quickFilter === 'all' ? 'bg-coffee-600 text-white' : 'bg-coffee-100 text-coffee-700 hover:bg-coffee-200'"
                                class="px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                                Semua
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="glass-card rounded-2xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-coffee-600 to-coffee-700 text-white">
                                <th class="px-6 py-4 text-left text-sm font-semibold">#</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">ID Transaksi</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Waktu</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Items</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Total</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold">Status</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-coffee-100">
                            <template x-for="(order, index) in filteredOrders" :key="order.id">
                                <tr class="hover:bg-coffee-50/50 transition-colors duration-200">
                                    <td class="px-6 py-4 text-sm text-coffee-600" x-text="index + 1"></td>
                                    <td class="px-6 py-4">
                                        <span class="font-mono font-semibold text-coffee-800" x-text="'#' + order.id.toString().padStart(5, '0')"></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="font-medium text-coffee-800" x-text="formatDate(order.created_at)"></p>
                                            <p class="text-xs text-coffee-500" x-text="formatTime(order.created_at)"></p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-coffee-600" x-text="(order.items?.length || 0) + ' item'"></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-semibold text-coffee-800" x-text="'Rp ' + formatRupiah(order.total_price)"></span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                                            Sukses
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button @click="showDetail(order.id)"
                                            class="px-4 py-2 text-coffee-600 hover:bg-coffee-100 rounded-lg transition-colors text-sm font-medium">
                                            Lihat Detail
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div x-show="filteredOrders.length === 0" class="text-center py-16">
                    <div class="w-20 h-20 bg-coffee-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-4xl">📋</span>
                    </div>
                    <h3 class="text-lg font-semibold text-coffee-800 mb-2">Tidak ada transaksi</h3>
                    <p class="text-coffee-500">Belum ada riwayat transaksi</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;

        function historyManager() {
            return {
                orders: @json($orders),
                filteredOrders: [],
                searchQuery: '',
                dateFilter: '',
                quickFilter: 'all',

                init() {
                    this.filteredOrders = [...this.orders];
                },

                filterOrders() {
                    this.quickFilter = '';
                    let result = [...this.orders];

                    // Search filter
                    if (this.searchQuery) {
                        const query = this.searchQuery.toLowerCase();
                        result = result.filter(o => 
                            o.id.toString().includes(query) ||
                            o.total_amount.toString().includes(query)
                        );
                    }

                    // Date filter
                    if (this.dateFilter) {
                        result = result.filter(o => {
                            const orderDate = new Date(o.created_at).toISOString().split('T')[0];
                            return orderDate === this.dateFilter;
                        });
                    }

                    this.filteredOrders = result;
                },

                setQuickFilter(filter) {
                    this.quickFilter = filter;
                    this.dateFilter = '';
                    this.searchQuery = '';

                    const now = new Date();
                    let result = [...this.orders];

                    if (filter === 'today') {
                        result = result.filter(o => {
                            const orderDate = new Date(o.created_at);
                            return orderDate.toDateString() === now.toDateString();
                        });
                    } else if (filter === 'week') {
                        const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
                        result = result.filter(o => {
                            const orderDate = new Date(o.created_at);
                            return orderDate >= weekAgo;
                        });
                    }

                    this.filteredOrders = result;
                },

                formatDate(dateString) {
                    return new Date(dateString).toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    });
                },

                formatTime(dateString) {
                    return new Date(dateString).toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },

                formatRupiah(value) {
                    return new Intl.NumberFormat('id-ID').format(value);
                },

                showDetail(orderId) {
                    axios.get(`/orders/${orderId}`)
                        .then(response => {
                            const order = response.data;
                            const itemsHtml = order.order_items.map(item => `
                                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f3d5bc;">
                                    <div>
                                        <strong style="color: #6f3a20;">${item.product?.name || 'Produk'}</strong><br>
                                        <small style="color: #a65d2e;">${item.quantity} x Rp ${this.formatRupiah(item.price)}</small>
                                    </div>
                                    <div style="font-weight: 600; color: #6f3a20;">Rp ${this.formatRupiah(item.quantity * item.price)}</div>
                                </div>
                            `).join('');

                            // Payment info
                            const cashReceived = order.cash_received || order.total_price;
                            const changeAmount = order.change_amount || 0;

                            Swal.fire({
                                title: '<span style="font-size: 20px;">🧾 Detail Transaksi</span>',
                                html: `
                                    <div style="text-align: left; font-size: 14px;">
                                        <div style="background: linear-gradient(135deg, #a65d2e 0%, #8b4926 100%); color: white; padding: 20px; border-radius: 12px; margin-bottom: 15px; text-align: center;">
                                            <div style="font-size: 24px; margin-bottom: 5px;">☕</div>
                                            <div style="font-size: 18px; font-weight: bold;">SAJI KOPI</div>
                                            <div style="font-size: 12px; opacity: 0.8; margin-top: 5px;">Transaksi #${order.id.toString().padStart(5, '0')}</div>
                                        </div>
                                        
                                        <div style="border-bottom: 2px dashed #f3d5bc; padding-bottom: 12px; margin-bottom: 12px;">
                                            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                                <span style="color: #a65d2e;">Tanggal</span>
                                                <span style="color: #6f3a20;">${this.formatDate(order.created_at)}</span>
                                            </div>
                                            <div style="display: flex; justify-content: space-between;">
                                                <span style="color: #a65d2e;">Waktu</span>
                                                <span style="color: #6f3a20;">${this.formatTime(order.created_at)}</span>
                                            </div>
                                        </div>
                                        
                                        <div style="margin-bottom: 15px;">
                                            <p style="font-weight: 600; color: #6f3a20; margin-bottom: 10px;">Detail Pesanan:</p>
                                            ${itemsHtml}
                                        </div>
                                        
                                        <div style="background: #fdf8f3; padding: 15px; border-radius: 12px; border: 1px solid #f3d5bc; margin-bottom: 15px;">
                                            <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold;">
                                                <span style="color: #6f3a20;">TOTAL</span>
                                                <span style="color: #a65d2e;">Rp ${this.formatRupiah(order.total_price)}</span>
                                            </div>
                                        </div>

                                        <div style="background: linear-gradient(135deg, #fdf8f3 0%, #f9ebe0 100%); padding: 15px; border-radius: 12px; border: 2px solid #e8d5c4; margin-bottom: 15px;">
                                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                                <span style="color: #5c4033; font-weight: 600;">💵 Uang Diterima</span>
                                                <span style="font-weight: 700; color: #5c4033;">Rp ${this.formatRupiah(cashReceived)}</span>
                                            </div>
                                            <div style="display: flex; justify-content: space-between; padding-top: 10px; border-top: 2px dashed #d4a574;">
                                                <span style="color: #059669; font-weight: 700; font-size: 16px;">🎉 Kembalian</span>
                                                <span style="font-weight: 800; font-size: 20px; color: #059669;">Rp ${this.formatRupiah(changeAmount)}</span>
                                            </div>
                                        </div>
                                        
                                        <div style="background: #d1fae5; padding: 12px; border-radius: 8px; text-align: center;">
                                            <span style="color: #065f46; font-weight: 600;">✓ Pembayaran Cash Berhasil</span>
                                        </div>
                                    </div>
                                `,
                                confirmButtonText: 'Tutup',
                                confirmButtonColor: '#a65d2e',
                                width: 420
                            });
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Tidak dapat memuat detail transaksi',
                                confirmButtonColor: '#a65d2e'
                            });
                        });
                }
            }
        }
    </script>
</body>

</html>
