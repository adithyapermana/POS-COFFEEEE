<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Produk - Saji Kopi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-gradient-to-br from-coffee-50 via-cream to-coffee-100 min-h-screen">
    <div x-data="productManager()">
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
                            <p class="text-xs text-coffee-600">Kelola Produk</p>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="hidden md:flex items-center space-x-2">
                        <a href="{{ route('products.manage') }}"
                            class="px-4 py-2 rounded-xl bg-coffee-600 text-white font-medium shadow-md">
                            📦 Produk
                        </a>
                        <a href="{{ route('orders.history') }}"
                            class="px-4 py-2 rounded-xl text-coffee-700 hover:bg-coffee-100 transition-all duration-200 font-medium">
                            📋 Riwayat
                        </a>
                        {{-- Laporan Keuangan hidden
                        <a href="{{ route('reports.index') }}"
                            class="px-4 py-2 rounded-xl text-coffee-700 hover:bg-coffee-100 transition-all duration-200 font-medium">
                            📊 Laporan
                        </a>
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
                        <div class="w-14 h-14 bg-gradient-to-br from-coffee-500 to-coffee-700 rounded-2xl flex items-center justify-center shadow-lg">
                            <span class="text-3xl">📦</span>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-coffee-800 font-display">Kelola Produk</h1>
                            <p class="text-coffee-600">Total <span class="font-semibold text-coffee-800">{{ $products->count() }}</span> produk tersedia</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Bar -->
            <div class="glass-card rounded-2xl p-4 mb-6 shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <!-- Search -->
                    <div class="relative flex-1 max-w-md">
                        <input type="text" x-model="searchQuery" @input="filterProducts()"
                            placeholder="Cari produk..."
                            class="w-full pl-10 pr-4 py-2.5 bg-coffee-50 border border-coffee-200 rounded-xl focus:ring-2 focus:ring-coffee-400 focus:border-transparent transition-all duration-200 placeholder-coffee-400">
                        <svg class="absolute left-3 top-3 w-5 h-5 text-coffee-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Sort -->
                        <select x-model="sortBy" @change="sortProducts()"
                            class="px-4 py-2.5 bg-coffee-50 border border-coffee-200 rounded-xl focus:ring-2 focus:ring-coffee-400 text-sm">
                            <option value="name">Nama A-Z</option>
                            <option value="name_desc">Nama Z-A</option>
                            <option value="price">Harga Terendah</option>
                            <option value="price_desc">Harga Tertinggi</option>
                            <option value="stock">Stok Terendah</option>
                            <option value="stock_desc">Stok Tertinggi</option>
                        </select>

                        <!-- Add Button -->
                        <button @click="openAddModal()"
                            class="flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-coffee-600 to-coffee-700 text-white rounded-xl hover:from-coffee-700 hover:to-coffee-800 transition-all duration-300 shadow-lg hover:shadow-xl font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Produk
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Table -->
            <div class="glass-card rounded-2xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-coffee-600 to-coffee-700 text-white">
                                <th class="px-6 py-4 text-left text-sm font-semibold">#</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Produk</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Harga</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold">Stok</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-coffee-100">
                            <template x-for="(product, index) in filteredProducts" :key="product.id">
                                <tr class="hover:bg-coffee-50/50 transition-colors duration-200">
                                    <td class="px-6 py-4 text-sm text-coffee-600" x-text="index + 1"></td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 bg-gradient-to-br from-coffee-100 to-coffee-200 rounded-xl flex items-center justify-center text-xl overflow-hidden">
                                                <template x-if="getProductImage(product)">
                                                    <img :src="getProductImage(product)" class="w-full h-full object-cover" :alt="product.name">
                                                </template>
                                                <template x-if="!getProductImage(product)">
                                                    <span>☕</span>
                                                </template>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-coffee-800" x-text="product.name"></p>
                                                <p class="text-xs text-coffee-500"><span x-text="product.category || 'coffee'"></span></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-semibold text-coffee-800" x-text="'Rp ' + formatRupiah(product.price)"></span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span :class="{
                                            'bg-green-100 text-green-700': product.stock > 10,
                                            'bg-amber-100 text-amber-700': product.stock > 0 && product.stock <= 10,
                                            'bg-red-100 text-red-700': product.stock === 0
                                        }" class="px-3 py-1 rounded-full text-sm font-medium" x-text="product.stock + ' pcs'">
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-center gap-2">
                                            <button @click="openEditModal(product)"
                                                class="p-2 text-coffee-600 hover:bg-coffee-100 rounded-lg transition-colors"
                                                title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button @click="confirmDelete(product.id)"
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div x-show="filteredProducts.length === 0" class="text-center py-16">
                    <div class="w-20 h-20 bg-coffee-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-4xl">📦</span>
                    </div>
                    <h3 class="text-lg font-semibold text-coffee-800 mb-2">Tidak ada produk ditemukan</h3>
                    <p class="text-coffee-500">Coba ubah kata kunci pencarian</p>
                </div>
            </div>
        </div>

        <!-- Modal Add/Edit Product -->
        <div x-show="showModal" x-cloak
            class="fixed inset-0 z-50 overflow-y-auto"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
            
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showModal = false"></div>

            <!-- Modal Content -->
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md transform transition-all"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-90"
                    @click.away="showModal = false">
                    
                    <!-- Modal Header -->
                    <div class="bg-gradient-to-r from-coffee-600 to-coffee-700 px-6 py-5 rounded-t-3xl">
                        <h3 class="text-xl font-display font-bold text-white" x-text="isEdit ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
                        <p class="text-coffee-200 text-sm" x-text="isEdit ? 'Perbarui informasi produk' : 'Isi form untuk menambah produk'"></p>
                    </div>

                    <!-- Modal Body -->
                    <form :action="isEdit ? '/products/' + formData.id : '/products'" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                        @csrf
                        <template x-if="isEdit">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <!-- Image Upload -->
                        <div>
                            <label class="block text-sm font-medium text-coffee-700 mb-2">Foto Produk</label>
                            <div class="flex items-center gap-4">
                                <!-- Preview -->
                                <div class="w-20 h-20 bg-coffee-100 rounded-xl flex items-center justify-center overflow-hidden border-2 border-dashed border-coffee-300">
                                    <template x-if="imagePreview">
                                        <img :src="imagePreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!imagePreview && formData.image">
                                        <img :src="formData.image" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!imagePreview && !formData.image">
                                        <span class="text-3xl">☕</span>
                                    </template>
                                </div>
                                <!-- Upload Button -->
                                <div class="flex-1">
                                    <input type="file" name="image" id="imageInput" accept="image/*" 
                                        @change="previewImage($event)"
                                        class="hidden">
                                    <label for="imageInput" 
                                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-coffee-100 text-coffee-700 rounded-xl hover:bg-coffee-200 transition-colors cursor-pointer font-medium text-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        Pilih Foto
                                    </label>
                                    <p class="text-xs text-coffee-500 mt-1">JPG, PNG max 2MB</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-coffee-700 mb-2">Nama Produk</label>
                            <input type="text" name="name" x-model="formData.name" required
                                class="w-full px-4 py-3 bg-coffee-50 border border-coffee-200 rounded-xl focus:ring-2 focus:ring-coffee-400 focus:border-transparent transition-all duration-200"
                                placeholder="Contoh: Kopi Americano">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-coffee-700 mb-2">Harga (Rp)</label>
                                <input type="number" name="price" x-model="formData.price" required min="0"
                                    class="w-full px-4 py-3 bg-coffee-50 border border-coffee-200 rounded-xl focus:ring-2 focus:ring-coffee-400 focus:border-transparent transition-all duration-200"
                                    placeholder="25000">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-coffee-700 mb-2">Stok</label>
                                <input type="number" name="stock" x-model="formData.stock" required min="0"
                                    class="w-full px-4 py-3 bg-coffee-50 border border-coffee-200 rounded-xl focus:ring-2 focus:ring-coffee-400 focus:border-transparent transition-all duration-200"
                                    placeholder="100">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-coffee-700 mb-2">Kategori</label>
                            <select name="category" x-model="formData.category"
                                class="w-full px-4 py-3 bg-coffee-50 border border-coffee-200 rounded-xl focus:ring-2 focus:ring-coffee-400 focus:border-transparent transition-all duration-200">
                                <option value="coffee">☕ Coffee</option>
                                <option value="non-coffee">🥤 Non-Coffee</option>
                                <option value="food">🍞 Food</option>
                                <option value="snack">🍪 Snack</option>
                            </select>
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="button" @click="showModal = false"
                                class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="flex-1 px-4 py-3 bg-gradient-to-r from-coffee-600 to-coffee-700 text-white rounded-xl hover:from-coffee-700 hover:to-coffee-800 transition-all duration-300 font-medium shadow-lg">
                                <span x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Produk'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function productManager() {
            return {
                products: @json($products),
                filteredProducts: [],
                searchQuery: '',
                sortBy: 'name',
                showModal: false,
                isEdit: false,
                imagePreview: null,
                formData: {
                    id: null,
                    name: '',
                    price: '',
                    stock: '',
                    category: 'coffee',
                    image: null
                },

                init() {
                    this.filteredProducts = [...this.products];
                    this.sortProducts();
                },

                filterProducts() {
                    const query = this.searchQuery.toLowerCase();
                    this.filteredProducts = this.products.filter(p =>
                        p.name.toLowerCase().includes(query)
                    );
                    this.sortProducts();
                },

                sortProducts() {
                    switch (this.sortBy) {
                        case 'name':
                            this.filteredProducts.sort((a, b) => a.name.localeCompare(b.name));
                            break;
                        case 'name_desc':
                            this.filteredProducts.sort((a, b) => b.name.localeCompare(a.name));
                            break;
                        case 'price':
                            this.filteredProducts.sort((a, b) => a.price - b.price);
                            break;
                        case 'price_desc':
                            this.filteredProducts.sort((a, b) => b.price - a.price);
                            break;
                        case 'stock':
                            this.filteredProducts.sort((a, b) => a.stock - b.stock);
                            break;
                        case 'stock_desc':
                            this.filteredProducts.sort((a, b) => b.stock - a.stock);
                            break;
                    }
                },

                previewImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.imagePreview = URL.createObjectURL(file);
                    }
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

                openAddModal() {
                    this.isEdit = false;
                    this.imagePreview = null;
                    this.formData = { id: null, name: '', price: '', stock: '', category: 'coffee', image: null };
                    document.getElementById('imageInput').value = '';
                    this.showModal = true;
                },

                openEditModal(product) {
                    this.isEdit = true;
                    this.imagePreview = null;
                    this.formData = {
                        id: product.id,
                        name: product.name,
                        price: product.price,
                        stock: product.stock,
                        category: product.category || 'coffee',
                        image: this.getProductImage(product)
                    };
                    document.getElementById('imageInput').value = '';
                    this.showModal = true;
                },

                confirmDelete(productId) {
                    Swal.fire({
                        title: 'Hapus Produk?',
                        text: 'Produk yang dihapus tidak dapat dikembalikan!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#a65d2e',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `/products/${productId}`;
                            form.innerHTML = `@csrf @method('DELETE')`;
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                },

                formatRupiah(value) {
                    return new Intl.NumberFormat('id-ID').format(value);
                }
            }
        }
    </script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif
</body>

</html>
