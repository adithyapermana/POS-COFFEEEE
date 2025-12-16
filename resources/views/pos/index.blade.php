<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasir - Saji Kopi</title>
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
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f9ebe0;
            border-radius: 3px;
        }
        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #d4935a;
            border-radius: 3px;
        }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #c17a3e;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-gradient-to-br from-coffee-50 via-cream to-coffee-100 min-h-screen">
    <div x-data="posSystem()">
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
                            <p class="text-xs text-coffee-600">Sistem Kasir</p>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="hidden md:flex items-center space-x-2">
                        <a href="{{ route('pos.index') }}"
                            class="px-4 py-2 rounded-xl bg-coffee-600 text-white font-medium shadow-md">
                            🛒 Kasir
                        </a>
                        <a href="{{ route('orders.history') }}"
                            class="px-4 py-2 rounded-xl text-coffee-700 hover:bg-coffee-100 transition-all duration-200 font-medium">
                            📋 Riwayat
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
                                <span class="ml-1 text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Kasir</span>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Products Section -->
                <div class="lg:col-span-2">
                    <!-- Search & Filter -->
                    <div class="glass-card rounded-2xl p-4 mb-6 shadow-lg">
                        <div class="flex flex-col sm:flex-row gap-4">
                            <div class="relative flex-1">
                                <input type="text" x-model="searchQuery" @input="filterProducts()"
                                    placeholder="Cari menu..."
                                    class="w-full pl-10 pr-4 py-3 bg-coffee-50 border border-coffee-200 rounded-xl focus:ring-2 focus:ring-coffee-400 focus:border-transparent transition-all duration-200 placeholder-coffee-400">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-coffee-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-coffee-600">
                                <span>Tersedia:</span>
                                <span class="font-bold text-coffee-800" x-text="filteredProducts.filter(p => p.stock > 0).length"></span>
                                <span>menu</span>
                            </div>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        <template x-for="product in filteredProducts" :key="product.id">
                            <div @click="product.stock > 0 && addToCart(product)"
                                :class="{
                                    'cursor-pointer hover:shadow-xl hover:-translate-y-1': product.stock > 0,
                                    'opacity-50 cursor-not-allowed': product.stock === 0
                                }"
                                class="glass-card rounded-2xl p-4 shadow-lg transition-all duration-300 group">
                                
                                <!-- Product Image -->
                                <div class="relative mb-3">
                                    <div class="w-full h-24 bg-gradient-to-br from-coffee-100 to-coffee-200 rounded-xl flex items-center justify-center group-hover:from-coffee-200 group-hover:to-coffee-300 transition-all duration-300 overflow-hidden">
                                        <template x-if="getProductImage(product)">
                                            <img :src="getProductImage(product)" class="w-full h-full object-cover" :alt="product.name">
                                        </template>
                                        <template x-if="!getProductImage(product)">
                                            <span class="text-4xl">☕</span>
                                        </template>
                                    </div>
                                    <template x-if="product.stock <= 10 && product.stock > 0">
                                        <span class="absolute -top-2 -right-2 bg-amber-500 text-white text-xs px-2 py-1 rounded-full font-medium">
                                            Sisa <span x-text="product.stock"></span>
                                        </span>
                                    </template>
                                    <template x-if="product.stock === 0">
                                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full font-medium">
                                            Habis
                                        </span>
                                    </template>
                                </div>

                                <!-- Product Info -->
                                <h3 class="font-semibold text-coffee-800 text-sm mb-1 line-clamp-2" x-text="product.name"></h3>
                                <p class="text-coffee-600 font-bold text-sm" x-text="'Rp ' + formatRupiah(product.price)"></p>
                            </div>
                        </template>
                    </div>

                    <!-- Empty State -->
                    <div x-show="filteredProducts.length === 0" class="glass-card rounded-2xl p-12 text-center shadow-lg">
                        <div class="w-20 h-20 bg-coffee-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-4xl">🔍</span>
                        </div>
                        <h3 class="text-lg font-semibold text-coffee-800 mb-2">Menu tidak ditemukan</h3>
                        <p class="text-coffee-500">Coba kata kunci lain</p>
                    </div>
                </div>

                <!-- Cart Section -->
                <div class="lg:col-span-1">
                    <div class="glass-card rounded-2xl shadow-lg sticky top-24 overflow-hidden">
                        <!-- Cart Header -->
                        <div class="bg-gradient-to-r from-coffee-600 to-coffee-700 px-5 py-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                        <span class="text-xl">🛒</span>
                                    </div>
                                    <div>
                                        <h2 class="font-display font-bold text-white">Keranjang</h2>
                                        <p class="text-coffee-200 text-xs" x-text="cart.length + ' item'"></p>
                                    </div>
                                </div>
                                <button x-show="cart.length > 0" @click="clearCart()"
                                    class="text-coffee-200 hover:text-white text-sm transition-colors">
                                    Hapus Semua
                                </button>
                            </div>
                        </div>

                        <!-- Cart Items -->
                        <div class="max-h-[400px] overflow-y-auto scrollbar-thin">
                            <template x-if="cart.length === 0">
                                <div class="p-8 text-center">
                                    <div class="w-16 h-16 bg-coffee-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <span class="text-3xl">🛒</span>
                                    </div>
                                    <p class="text-coffee-500 text-sm">Keranjang kosong</p>
                                    <p class="text-coffee-400 text-xs mt-1">Klik menu untuk menambahkan</p>
                                </div>
                            </template>

                            <template x-for="(item, index) in cart" :key="item.id">
                                <div class="p-4 border-b border-coffee-100 hover:bg-coffee-50/50 transition-colors">
                                    <div class="flex items-start gap-3">
                                        <div class="w-12 h-12 bg-gradient-to-br from-coffee-100 to-coffee-200 rounded-xl flex items-center justify-center flex-shrink-0">
                                            <span class="text-xl">☕</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-medium text-coffee-800 text-sm truncate" x-text="item.name"></h4>
                                            <p class="text-coffee-600 text-xs" x-text="'Rp ' + formatRupiah(item.price)"></p>
                                            
                                            <!-- Quantity Controls -->
                                            <div class="flex items-center justify-between mt-2">
                                                <div class="flex items-center gap-2">
                                                    <button @click="decreaseQty(index)"
                                                        class="w-7 h-7 bg-coffee-100 hover:bg-coffee-200 rounded-lg flex items-center justify-center transition-colors">
                                                        <span class="text-coffee-700 font-bold">−</span>
                                                    </button>
                                                    <span class="w-8 text-center font-semibold text-coffee-800" x-text="item.qty"></span>
                                                    <button @click="increaseQty(index)"
                                                        class="w-7 h-7 bg-coffee-600 hover:bg-coffee-700 rounded-lg flex items-center justify-center transition-colors">
                                                        <span class="text-white font-bold">+</span>
                                                    </button>
                                                </div>
                                                <span class="font-semibold text-coffee-800 text-sm" x-text="'Rp ' + formatRupiah(item.price * item.qty)"></span>
                                            </div>
                                        </div>
                                        <button @click="removeItem(index)"
                                            class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Cart Footer -->
                        <div class="p-5 bg-coffee-50/50 border-t border-coffee-100">
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-coffee-600 font-medium">Total</span>
                                <span class="text-2xl font-bold text-coffee-800" x-text="'Rp ' + formatRupiah(totalPrice)"></span>
                            </div>
                            <button @click="processCheckout()" :disabled="cart.length === 0"
                                :class="{
                                    'bg-gradient-to-r from-coffee-600 to-coffee-700 hover:from-coffee-700 hover:to-coffee-800 shadow-lg hover:shadow-xl': cart.length > 0,
                                    'bg-gray-300 cursor-not-allowed': cart.length === 0
                                }"
                                class="w-full py-4 text-white font-semibold rounded-xl transition-all duration-300 flex items-center justify-center gap-2">
                                <span class="text-xl">💳</span>
                                <span>Bayar Sekarang</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;

        function posSystem() {
            return {
                products: @json($products),
                filteredProducts: [],
                cart: [],
                searchQuery: '',
                receiptData: null,

                init() {
                    this.filteredProducts = [...this.products];
                },

                filterProducts() {
                    const query = this.searchQuery.toLowerCase();
                    this.filteredProducts = this.products.filter(p =>
                        p.name.toLowerCase().includes(query)
                    );
                },

                getProductImage(product) {
                    if (product.image) {
                        // Check if it's a URL or a storage path
                        if (product.image.startsWith('http')) {
                            return product.image;
                        }
                        return '/storage/' + product.image;
                    }
                    return null;
                },

                addToCart(product) {
                    const existing = this.cart.find(item => item.id === product.id);
                    if (existing) {
                        if (existing.qty < product.stock) {
                            existing.qty++;
                            this.showToast('success', `${product.name} +1`);
                        } else {
                            this.showToast('warning', 'Stok tidak mencukupi');
                        }
                    } else {
                        this.cart.push({
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            qty: 1,
                            maxStock: product.stock
                        });
                        this.showToast('success', `${product.name} ditambahkan`);
                    }
                },

                increaseQty(index) {
                    const item = this.cart[index];
                    if (item.qty < item.maxStock) {
                        item.qty++;
                    } else {
                        this.showToast('warning', 'Stok tidak mencukupi');
                    }
                },

                decreaseQty(index) {
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty--;
                    } else {
                        this.removeItem(index);
                    }
                },

                removeItem(index) {
                    this.cart.splice(index, 1);
                },

                clearCart() {
                    Swal.fire({
                        title: 'Hapus Keranjang?',
                        text: 'Semua item akan dihapus',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#a65d2e',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.cart = [];
                        }
                    });
                },

                showToast(icon, title) {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true
                    });
                    Toast.fire({ icon, title });
                },

                formatRupiah(value) {
                    return new Intl.NumberFormat('id-ID').format(value);
                },

                generateTransactionId() {
                    const date = new Date();
                    const y = date.getFullYear().toString().slice(-2);
                    const m = String(date.getMonth() + 1).padStart(2, '0');
                    const d = String(date.getDate()).padStart(2, '0');
                    const rand = Math.floor(Math.random() * 10000).toString().padStart(4, '0');
                    return `TRX${y}${m}${d}${rand}`;
                },

                get totalPrice() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },

                cashReceived: 0,
                changeAmount: 0,

                processCheckout() {
                    if (this.cart.length === 0) return;

                    const self = this;
                    self.cashReceived = 0;
                    self.changeAmount = 0;
                    const total = self.totalPrice;

                    // Quick amount suggestions
                    const quickAmounts = [
                        { label: 'Uang Pas', value: total },
                        { label: 'Rp 50.000', value: 50000 },
                        { label: 'Rp 100.000', value: 100000 },
                        { label: 'Rp 150.000', value: 150000 },
                        { label: 'Rp 200.000', value: 200000 },
                        { label: 'Rp 500.000', value: 500000 }
                    ];

                    const quickBtnsHtml = quickAmounts.map(amt => `
                        <button type="button" class="quick-amt-btn" data-amount="${amt.value}"
                            style="background: linear-gradient(135deg, #f9f5f0 0%, #f0e6d8 100%); 
                                   border: 2px solid #d4a574; padding: 10px 14px; border-radius: 10px; 
                                   font-size: 13px; font-weight: 600; color: #8b5a2b; cursor: pointer;
                                   transition: all 0.2s ease;">
                            ${amt.label}
                        </button>
                    `).join('');

                    Swal.fire({
                        title: '<span style="font-size: 22px;">💵 Pembayaran Cash</span>',
                        html: `
                            <div style="text-align: center;">
                                <!-- Total Section -->
                                <div style="background: linear-gradient(135deg, #a65d2e 0%, #8b4926 100%); padding: 20px; border-radius: 14px; margin-bottom: 20px; color: white;">
                                    <p style="font-size: 13px; margin-bottom: 5px; opacity: 0.9;">Total yang harus dibayar</p>
                                    <p id="totalDisplay" style="font-size: 32px; font-weight: bold; margin: 0;">Rp ${self.formatRupiah(total)}</p>
                                </div>

                                <!-- Cash Input -->
                                <div style="background: #fdf8f3; padding: 20px; border-radius: 14px; margin-bottom: 15px; border: 2px solid #e8d5c4;">
                                    <label style="display: block; text-align: left; font-size: 14px; font-weight: 600; color: #5c4033; margin-bottom: 10px;">💰 Uang Diterima</label>
                                    <div style="position: relative;">
                                        <span style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-size: 20px; font-weight: 700; color: #a65d2e;">Rp</span>
                                        <input type="text" id="cashInput" placeholder="0" autocomplete="off"
                                            style="width: 100%; padding: 16px 16px 16px 55px; font-size: 28px; font-weight: bold; 
                                                   text-align: right; border: 3px solid #d4a574; border-radius: 12px; 
                                                   outline: none; color: #5c4033; background: white; transition: all 0.2s;">
                                    </div>
                                </div>

                                <!-- Quick Amounts -->
                                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px;">
                                    ${quickBtnsHtml}
                                </div>

                                <!-- Change Display -->
                                <div id="changeSection" style="display: none;">
                                    <div id="changeOk" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); padding: 18px; border-radius: 14px; border: 2px solid #6ee7b7;">
                                        <div style="display: flex; justify-content: space-between; align-items: center;">
                                            <span style="font-size: 18px; font-weight: 600; color: #065f46;">🎉 Kembalian</span>
                                            <span id="changeDisplay" style="font-size: 28px; font-weight: bold; color: #059669;">Rp 0</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Insufficient Warning -->
                                <div id="insufficientSection" style="display: none; background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%); padding: 18px; border-radius: 14px; border: 2px solid #fca5a5;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-size: 16px; font-weight: 600; color: #dc2626;">⚠️ Uang Kurang</span>
                                        <span id="shortageDisplay" style="font-size: 22px; font-weight: bold; color: #dc2626;">Rp 0</span>
                                    </div>
                                </div>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: '✓ Proses Pembayaran',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#10b981',
                        cancelButtonColor: '#6b7280',
                        width: 480,
                        didOpen: () => {
                            const cashInput = document.getElementById('cashInput');
                            const changeSection = document.getElementById('changeSection');
                            const insufficientSection = document.getElementById('insufficientSection');
                            const changeDisplay = document.getElementById('changeDisplay');
                            const shortageDisplay = document.getElementById('shortageDisplay');
                            const confirmBtn = Swal.getConfirmButton();
                            
                            confirmBtn.disabled = true;
                            confirmBtn.style.opacity = '0.5';
                            confirmBtn.style.cursor = 'not-allowed';

                            const formatNum = (n) => new Intl.NumberFormat('id-ID').format(n);
                            const parseNum = (s) => parseInt(s.replace(/[^0-9]/g, '')) || 0;

                            const updateChange = (val) => {
                                const cash = typeof val === 'number' ? val : parseNum(val);
                                if (typeof val === 'string' && val) {
                                    cashInput.value = formatNum(cash);
                                }
                                
                                if (cash >= total) {
                                    const change = cash - total;
                                    changeSection.style.display = 'block';
                                    insufficientSection.style.display = 'none';
                                    changeDisplay.textContent = 'Rp ' + formatNum(change);
                                    confirmBtn.disabled = false;
                                    confirmBtn.style.opacity = '1';
                                    confirmBtn.style.cursor = 'pointer';
                                } else if (cash > 0) {
                                    changeSection.style.display = 'none';
                                    insufficientSection.style.display = 'block';
                                    shortageDisplay.textContent = 'Rp ' + formatNum(total - cash);
                                    confirmBtn.disabled = true;
                                    confirmBtn.style.opacity = '0.5';
                                    confirmBtn.style.cursor = 'not-allowed';
                                } else {
                                    changeSection.style.display = 'none';
                                    insufficientSection.style.display = 'none';
                                    confirmBtn.disabled = true;
                                    confirmBtn.style.opacity = '0.5';
                                    confirmBtn.style.cursor = 'not-allowed';
                                }
                            };

                            cashInput.addEventListener('input', (e) => updateChange(e.target.value));
                            cashInput.addEventListener('focus', () => {
                                cashInput.style.borderColor = '#a65d2e';
                                cashInput.style.boxShadow = '0 0 0 4px rgba(166, 93, 46, 0.15)';
                            });
                            cashInput.addEventListener('blur', () => {
                                cashInput.style.borderColor = '#d4a574';
                                cashInput.style.boxShadow = 'none';
                            });

                            document.querySelectorAll('.quick-amt-btn').forEach(btn => {
                                btn.addEventListener('click', () => {
                                    const amt = parseInt(btn.dataset.amount);
                                    cashInput.value = formatNum(amt);
                                    updateChange(amt);
                                });
                                btn.addEventListener('mouseenter', () => {
                                    btn.style.background = 'linear-gradient(135deg, #a65d2e 0%, #8b4926 100%)';
                                    btn.style.color = 'white';
                                    btn.style.borderColor = '#a65d2e';
                                });
                                btn.addEventListener('mouseleave', () => {
                                    btn.style.background = 'linear-gradient(135deg, #f9f5f0 0%, #f0e6d8 100%)';
                                    btn.style.color = '#8b5a2b';
                                    btn.style.borderColor = '#d4a574';
                                });
                            });

                            cashInput.focus();
                        },
                        preConfirm: () => {
                            const cashInput = document.getElementById('cashInput');
                            const cash = parseInt(cashInput.value.replace(/[^0-9]/g, '')) || 0;
                            if (cash < total) {
                                Swal.showValidationMessage('Uang yang diterima kurang dari total!');
                                return false;
                            }
                            return { cash, change: cash - total };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            self.cashReceived = result.value.cash;
                            self.changeAmount = result.value.change;
                            self.confirmPayment();
                        }
                    });
                },

                confirmPayment() {
                    const self = this;

                    Swal.fire({
                        title: 'Memproses Pembayaran...',
                        html: '<div style="font-size: 14px; color: #6b7280;">Mohon tunggu sebentar</div>',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    axios.post('/checkout', {
                        cart: this.cart,
                        total_amount: this.totalPrice,
                        customer_name: 'Pelanggan',
                        payment_method: 'cash',
                        cash_received: this.cashReceived,
                        change_amount: this.changeAmount
                    })
                        .then(response => {
                            const now = new Date();
                            self.receiptData = {
                                transactionId: self.generateTransactionId(),
                                date: now.toLocaleDateString('id-ID', {
                                    weekday: 'long',
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric'
                                }),
                                time: now.toLocaleTimeString('id-ID', {
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    second: '2-digit'
                                }),
                                items: [...self.cart],
                                subtotal: self.totalPrice,
                                total: self.totalPrice,
                                cashReceived: self.cashReceived,
                                changeAmount: self.changeAmount
                            };

                            self.showReceipt();
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Pembayaran Gagal!',
                                text: error.response?.data?.message || 'Terjadi kesalahan sistem',
                                confirmButtonColor: '#a65d2e'
                            });
                        });
                },

                showReceipt() {
                    const self = this;
                    const itemsHtml = self.receiptData.items.map(item => `
                        <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0;">
                            <div style="text-align: left;">
                                <strong>${item.name}</strong><br>
                                <small style="color: #666;">${item.qty} x Rp ${self.formatRupiah(item.price)}</small>
                            </div>
                            <div style="font-weight: 600;">Rp ${self.formatRupiah(item.price * item.qty)}</div>
                        </div>
                    `).join('');

                    Swal.fire({
                        title: '<span style="font-size: 20px;">🧾 Struk Digital</span>',
                        html: `
                            <div style="text-align: left; font-size: 14px; max-height: 400px; overflow-y: auto;">
                                <div style="background: linear-gradient(135deg, #a65d2e 0%, #8b4926 100%); color: white; padding: 20px; border-radius: 12px; margin-bottom: 15px; text-align: center;">
                                    <div style="font-size: 30px; margin-bottom: 5px;">☕</div>
                                    <div style="font-size: 20px; font-weight: bold;">SAJI KOPI</div>
                                    <div style="font-size: 12px; opacity: 0.8;">Jl. Coffee Street No. 123</div>
                                    <div style="font-size: 12px; opacity: 0.8;">Telp: (021) 123-4567</div>
                                </div>
                                
                                <div style="border-bottom: 2px dashed #e5e7eb; padding-bottom: 12px; margin-bottom: 12px;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                        <span style="color: #6b7280;">No. Transaksi</span>
                                        <span style="font-weight: 600; font-family: monospace;">${self.receiptData.transactionId}</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                        <span style="color: #6b7280;">Tanggal</span>
                                        <span>${self.receiptData.date}</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between;">
                                        <span style="color: #6b7280;">Waktu</span>
                                        <span>${self.receiptData.time}</span>
                                    </div>
                                </div>
                                
                                <div style="border-bottom: 2px dashed #e5e7eb; padding-bottom: 12px; margin-bottom: 12px;">
                                    ${itemsHtml}
                                </div>
                                
                                <div style="margin-bottom: 15px;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; color: #6b7280;">
                                        <span>Subtotal</span>
                                        <span>Rp ${self.formatRupiah(self.receiptData.subtotal)}</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; color: #6b7280;">
                                        <span>Pajak (0%)</span>
                                        <span>Rp 0</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; padding-top: 10px; border-top: 1px solid #e5e7eb;">
                                        <span>TOTAL</span>
                                        <span style="color: #a65d2e;">Rp ${self.formatRupiah(self.receiptData.total)}</span>
                                    </div>
                                </div>

                                <div style="background: #fdf8f3; padding: 15px; border-radius: 10px; margin-bottom: 15px; border: 2px solid #e8d5c4;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                        <span style="color: #5c4033; font-weight: 600;">💵 Tunai</span>
                                        <span style="font-weight: 700; color: #5c4033;">Rp ${self.formatRupiah(self.receiptData.cashReceived)}</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; padding-top: 10px; border-top: 2px dashed #d4a574;">
                                        <span style="color: #059669; font-weight: 700; font-size: 16px;">🎉 Kembalian</span>
                                        <span style="font-weight: 800; font-size: 20px; color: #059669;">Rp ${self.formatRupiah(self.receiptData.changeAmount)}</span>
                                    </div>
                                </div>
                                
                                <div style="background: #d1fae5; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 15px;">
                                    <span style="color: #065f46; font-weight: 600;">✓ Pembayaran Cash Berhasil</span>
                                </div>
                                
                                <div style="text-align: center; color: #9ca3af; font-size: 12px;">
                                    <p>================================</p>
                                    <p style="font-weight: 500;">Terima Kasih Atas Kunjungan Anda!</p>
                                    <p>Simpan struk ini sebagai bukti pembayaran</p>
                                    <p>================================</p>
                                </div>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: '🖨️ Cetak Struk',
                        cancelButtonText: '✓ Selesai',
                        confirmButtonColor: '#a65d2e',
                        cancelButtonColor: '#10b981',
                        width: 420,
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            self.printReceipt();
                        } else {
                            self.cart = [];
                            window.location.reload();
                        }
                    });
                },

                printReceipt() {
                    const self = this;
                    const printWindow = window.open('', '_blank');
                    printWindow.document.write(`
                        <html>
                        <head>
                            <title>Struk Pembayaran</title>
                            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
                            <style>
                                * { margin: 0; padding: 0; box-sizing: border-box; }
                                body { 
                                    font-family: 'Poppins', sans-serif; 
                                    padding: 20px;
                                    max-width: 300px;
                                    margin: 0 auto;
                                }
                                .header {
                                    text-align: center;
                                    padding-bottom: 15px;
                                    border-bottom: 2px dashed #ccc;
                                    margin-bottom: 15px;
                                }
                                .header h1 { font-size: 24px; margin-bottom: 5px; }
                                .header p { font-size: 12px; color: #666; }
                                .info { margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px dashed #ccc; }
                                .info div { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; }
                                .items { margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px dashed #ccc; }
                                .item { margin-bottom: 10px; }
                                .item-name { font-weight: 600; }
                                .item-detail { display: flex; justify-content: space-between; font-size: 12px; color: #666; }
                                .total-section { margin-bottom: 15px; }
                                .total-row { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; }
                                .total-final { display: flex; justify-content: space-between; font-weight: bold; font-size: 16px; padding-top: 10px; border-top: 1px solid #ccc; }
                                .payment-section { background: #f8f4ef; padding: 12px; border-radius: 8px; margin-bottom: 15px; border: 1px dashed #ccc; }
                                .payment-row { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px; }
                                .payment-row.change { font-weight: bold; font-size: 15px; color: #059669; padding-top: 8px; border-top: 1px dashed #ccc; margin-top: 5px; margin-bottom: 0; }
                                .footer { text-align: center; font-size: 12px; color: #666; }
                                .success { background: #d1fae5; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 15px; }
                                .success p { color: #065f46; font-weight: 600; }
                                @media print { body { padding: 0; } .payment-section { background: #f5f5f5; } }
                            </style>
                        </head>
                        <body>
                            <div class="header">
                                <h1>☕ SAJI KOPI</h1>
                                <p>Jl. Coffee Street No. 123</p>
                                <p>Telp: (021) 123-4567</p>
                            </div>
                            <div class="info">
                                <div><span>No. Transaksi</span><span>${self.receiptData.transactionId}</span></div>
                                <div><span>Tanggal</span><span>${self.receiptData.date}</span></div>
                                <div><span>Waktu</span><span>${self.receiptData.time}</span></div>
                            </div>
                            <div class="items">
                                ${self.receiptData.items.map(item => `
                                    <div class="item">
                                        <div class="item-name">${item.name}</div>
                                        <div class="item-detail">
                                            <span>${item.qty} x Rp ${self.formatRupiah(item.price)}</span>
                                            <span>Rp ${self.formatRupiah(item.price * item.qty)}</span>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                            <div class="total-section">
                                <div class="total-row"><span>Subtotal</span><span>Rp ${self.formatRupiah(self.receiptData.subtotal)}</span></div>
                                <div class="total-row"><span>Pajak (0%)</span><span>Rp 0</span></div>
                                <div class="total-final"><span>TOTAL</span><span>Rp ${self.formatRupiah(self.receiptData.total)}</span></div>
                            </div>
                            <div class="payment-section">
                                <div class="payment-row"><span>💵 Tunai</span><span>Rp ${self.formatRupiah(self.receiptData.cashReceived)}</span></div>
                                <div class="payment-row change"><span>🎉 Kembalian</span><span>Rp ${self.formatRupiah(self.receiptData.changeAmount)}</span></div>
                            </div>
                            <div class="success">
                                <p>✓ Pembayaran Cash Berhasil</p>
                            </div>
                            <div class="footer">
                                <p>================================</p>
                                <p><strong>Terima Kasih Atas Kunjungan Anda!</strong></p>
                                <p>Simpan struk ini sebagai bukti pembayaran</p>
                                <p>================================</p>
                            </div>
                        </body>
                        </html>
                    `);
                    printWindow.document.close();
                    printWindow.focus();
                    setTimeout(() => {
                        printWindow.print();
                        printWindow.close();
                        self.cart = [];
                        window.location.reload();
                    }, 250);
                }
            }
        }
    </script>
</body>

</html>
