<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Coffee Shop</title>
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
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Logo & Brand -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-coffee-700 rounded-full mb-4 shadow-lg">
                    <svg class="w-10 h-10 text-cream" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M2,21V19H20V21H2M20,8V5H18V8H20M20,3A2,2 0 0,1 22,5V8A2,2 0 0,1 20,10H18V13A4,4 0 0,1 14,17H8A4,4 0 0,1 4,13V3H20M16,5H6V13A2,2 0 0,0 8,15H14A2,2 0 0,0 16,13V5Z"/>
                    </svg>
                </div>
                <h1 class="font-display text-3xl font-bold text-coffee-800">Coffee Shop</h1>
                <p class="text-coffee-600 text-sm mt-1">Point of Sale System</p>
            </div>

            <!-- Register Card -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 border border-coffee-100">
                <h2 class="font-display text-2xl font-semibold text-coffee-800 mb-1">Buat Akun Baru</h2>
                <div class="flex items-center gap-2 mb-6">
                    <span class="text-sm text-coffee-500">Akun baru otomatis jadi</span>
                    <span class="inline-flex items-center gap-1 bg-coffee-100 text-coffee-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                        </svg>
                        Kasir
                    </span>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        <div class="flex items-center gap-2 mb-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-medium">Terjadi kesalahan</span>
                        </div>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-coffee-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-coffee-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </span>
                            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                placeholder="Nama lengkap Anda"
                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-coffee-200 bg-cream focus:border-coffee-500 focus:ring-2 focus:ring-coffee-200 transition-all outline-none" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-coffee-700 mb-2">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-coffee-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                placeholder="nama@email.com"
                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-coffee-200 bg-cream focus:border-coffee-500 focus:ring-2 focus:ring-coffee-200 transition-all outline-none" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-coffee-700 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-coffee-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </span>
                            <input type="password" name="password" required
                                placeholder="Minimal 8 karakter"
                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-coffee-200 bg-cream focus:border-coffee-500 focus:ring-2 focus:ring-coffee-200 transition-all outline-none" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-coffee-700 mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-coffee-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </span>
                            <input type="password" name="password_confirmation" required
                                placeholder="Ulangi password"
                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-coffee-200 bg-cream focus:border-coffee-500 focus:ring-2 focus:ring-coffee-200 transition-all outline-none" />
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-gradient-to-r from-coffee-600 to-coffee-700 px-4 py-3.5 text-white font-semibold hover:from-coffee-700 hover:to-coffee-800 transition-all shadow-lg shadow-coffee-200 hover:shadow-xl hover:shadow-coffee-300 transform hover:-translate-y-0.5">
                        Buat Akun
                    </button>
                </form>

                <div class="text-sm text-coffee-600 mt-6 text-center">
                    Sudah punya akun?
                    <a class="text-coffee-700 font-semibold hover:text-coffee-800 hover:underline" href="{{ route('login') }}">Masuk Sekarang</a>
                </div>
            </div>

            <!-- Footer -->
            <p class="text-center text-coffee-400 text-xs mt-6">
                © 2025 Coffee Shop POS. All rights reserved.
            </p>
        </div>
    </div>
</body>

</html>