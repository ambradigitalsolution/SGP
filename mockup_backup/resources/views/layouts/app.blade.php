<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SGP Book Affiliate - Aplikasi Penjualan Buku Tulis')</title>
    
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            950: '#1e1b4b',
                        },
                        dark: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0b0f19;
            color: #f1f5f9;
        }
        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }
        /* Glassmorphism custom utilities */
        .glass-card {
            background: rgba(30, 41, 59, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-nav {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .gradient-text {
            background: linear-gradient(135deg, #a5b4fc 0%, #6366f1 50%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .gradient-border-btn {
            position: relative;
            background: linear-gradient(90deg, #6366f1, #a5b4fc);
            border: none;
            z-index: 1;
        }
        .gradient-border-btn::before {
            content: '';
            position: absolute;
            top: 1px;
            left: 1px;
            right: 1px;
            bottom: 1px;
            background: #0f172a;
            border-radius: inherit;
            z-index: -1;
            transition: background 0.3s ease;
        }
        .gradient-border-btn:hover::before {
            background: transparent;
        }
    </style>
    @yield('styles')
</head>
<body class="min-h-screen flex flex-col selection:bg-primary-500 selection:text-white pb-20 md:pb-0" x-data="{ mobileMenuOpen: false }">

    <!-- Referral Alert / Tracker Badge (For Demo & Actual Use) -->
    <div x-data="{ 
        refCode: '', 
        init() {
            const urlParams = new URLSearchParams(window.location.search);
            const ref = urlParams.get('ref');
            if (ref) {
                localStorage.setItem('affiliate_ref', ref);
                this.refCode = ref;
            } else {
                this.refCode = localStorage.getItem('affiliate_ref') || '';
            }
        }
    }" x-show="refCode" x-cloak class="bg-indigo-600/90 text-white text-xs font-semibold py-2 px-4 text-center sticky top-0 z-50 backdrop-blur-md flex items-center justify-center gap-2 border-b border-indigo-500/50">
        <i class="fa-solid fa-link-slash animate-pulse text-indigo-200"></i>
        <span>Link Referral Aktif: <strong class="bg-indigo-900 px-2 py-0.5 rounded text-indigo-300 font-mono tracking-wider" x-text="refCode"></strong> (Anda berbelanja dengan kode afiliasi mitra kami)</span>
        <button @click="localStorage.removeItem('affiliate_ref'); refCode = '';" class="ml-3 hover:text-red-200 transition">
            <i class="fa-solid fa-circle-xmark"></i>
        </button>
    </div>

    <!-- Navigation Header -->
    <nav class="glass-nav sticky top-0 z-40 w-full transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <!-- TEMPAT LOGO: Silakan ganti src dengan path file logo Anda nanti -->
                    <img src="/images/SGP.png" alt="SGP Logo" class="h-10 w-auto object-contain">
                    <div class="hidden sm:block">
                        <span class="text-xl font-bold font-outfit tracking-wide text-white">Sahabat <span class="text-primary-400">Garis Pintar</span></span>
                        <span class="block text-[10px] tracking-widest text-gray-400 uppercase font-medium">Affiliate Program</span>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8 font-medium text-sm text-gray-300">
                    <a href="/" class="hover:text-primary-400 transition-colors py-2 flex items-center gap-2">
                        <i class="fa-solid fa-store text-xs"></i> Katalog Buku
                    </a>
                    <a href="/affiliate/dashboard" class="hover:text-primary-400 transition-colors py-2 flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-xs"></i> Dashboard Mitra
                    </a>
                    <a href="/admin/dashboard" class="hover:text-primary-400 transition-colors py-2 flex items-center gap-2">
                        <i class="fa-solid fa-user-shield text-xs"></i> Admin Panel
                    </a>
                </div>

                <!-- Right Side Buttons (Auth Simulation) -->
                <div class="hidden md:flex items-center gap-4">
                    <a href="/login" class="text-sm font-semibold text-gray-300 hover:text-white transition">Masuk</a>
                    <a href="/register" class="bg-primary-600 hover:bg-primary-500 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-primary-600/30 transition-all duration-300 hover:translate-y-[-1px] active:translate-y-0">
                        Daftar Mitra
                    </a>
                </div>

            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-white/5 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Branding -->
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <!-- TEMPAT LOGO FOOTER -->
                        <img src="/images/SGP.png" alt="SGP Logo" class="h-8 w-auto object-contain opacity-90">
                        <span class="text-lg font-bold font-outfit tracking-wide text-white">Sahabat <span class="text-primary-400">Garis Pintar</span></span>
                    </div>
                    <p class="text-sm text-gray-400 max-w-sm">
                        Buku tulis Sahabat Garis Pintar yang menyajikan konten edukatif melalui cerita, ilustrasi, dan aktivitas. Bagikan tautan produk, bantu anak-anak mendapat bacaan berkualitas, dan nikmati komisi 10% di setiap transaksi.
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-semibold font-outfit mb-4">Menu</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/" class="hover:text-primary-400 transition">Katalog Utama</a></li>
                        <li><a href="/register" class="hover:text-primary-400 transition">Registrasi Mitra</a></li>
                        <li><a href="/login" class="hover:text-primary-400 transition">Login Area</a></li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-semibold font-outfit mb-4">Teknologi</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><span class="bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded">Laravel 12</span></li>
                        <li><span class="bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded">Tailwind CSS</span></li>
                        <li><span class="bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded">Alpine.js</span></li>
                        <li><span class="bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded">PWA Ready</span></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-white/5 mt-12 pt-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-xs text-gray-500">
                    &copy; 2026 SGP Books. All rights reserved.
                </p>
                <div class="flex gap-4 text-sm text-gray-500">
                    <span class="hover:text-gray-400 cursor-pointer"><i class="fa-brands fa-facebook"></i></span>
                    <span class="hover:text-gray-400 cursor-pointer"><i class="fa-brands fa-instagram"></i></span>
                    <span class="hover:text-gray-400 cursor-pointer"><i class="fa-brands fa-whatsapp"></i></span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation (App Feel) -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-slate-950 border-t border-white/10 z-50 flex justify-between items-center px-1 pb-safe" style="padding-bottom: env(safe-area-inset-bottom); box-shadow: 0 -10px 30px rgba(0,0,0,0.3);">
        <a href="/" class="flex-1 flex flex-col items-center justify-center py-3 text-[10px] font-bold text-gray-400 hover:text-primary-400 uppercase tracking-wider transition-all {{ request()->is('/') ? 'text-primary-400' : '' }}">
            <i class="fa-solid fa-store text-xl mb-1"></i>
            Katalog
        </a>
        <a href="/affiliate/dashboard" class="flex-1 flex flex-col items-center justify-center py-3 text-[10px] font-bold text-gray-400 hover:text-primary-400 uppercase tracking-wider transition-all {{ request()->is('affiliate*') ? 'text-primary-400' : '' }}">
            <i class="fa-solid fa-wallet text-xl mb-1"></i>
            Mitra
        </a>
        <a href="/admin/dashboard" class="flex-1 flex flex-col items-center justify-center py-3 text-[10px] font-bold text-gray-400 hover:text-primary-400 uppercase tracking-wider transition-all {{ request()->is('admin*') ? 'text-primary-400' : '' }}">
            <i class="fa-solid fa-shield-cat text-xl mb-1"></i>
            Admin
        </a>
        <a href="/login" class="flex-1 flex flex-col items-center justify-center py-3 text-[10px] font-bold text-gray-400 hover:text-primary-400 uppercase tracking-wider transition-all {{ request()->is('login') || request()->is('register') ? 'text-primary-400' : '' }}">
            <i class="fa-solid fa-user text-xl mb-1"></i>
            Akun
        </a>
    </div>

    @yield('scripts')
</body>
</html>
