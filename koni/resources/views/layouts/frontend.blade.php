<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KONI Kota Tangerang - Komite Olahraga Nasional Indonesia">
    <title>@yield('title', 'KONI Kota Tangerang')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'display': ['Playfair Display', 'serif'],
                    },
                    colors: {
                        primary: {
                            50: '#fef3f2',
                            100: '#fee4e2',
                            200: '#fececa',
                            300: '#fcaba4',
                            400: '#f87a6f',
                            500: '#ef5043',
                            600: '#C41E3A',
                            700: '#a41830',
                            800: '#88172d',
                            900: '#74182c',
                        },
                        secondary: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            300: '#fcd34d',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f',
                        },
                        navy: {
                            50: '#f0f4f8',
                            100: '#d9e2ec',
                            200: '#bcccdc',
                            300: '#9fb3c8',
                            400: '#829ab1',
                            500: '#627d98',
                            600: '#486581',
                            700: '#334e68',
                            800: '#243b53',
                            900: '#102a43',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }
        .font-display { font-family: 'Playfair Display', serif; }
        
        /* Modern Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .glass-dark {
            background: rgba(16, 42, 67, 0.7);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Professional Gradient */
        .hero-gradient {
            background: linear-gradient(135deg, #102a43 0%, #243b53 40%, #334e68 100%);
        }
        
        /* Modern Card Animations - ReactBits Style */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .card-hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }
        .card-hover:hover::before {
            left: 100%;
        }
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px -12px rgba(0,0,0,0.25), 0 0 0 1px rgba(255,255,255,0.1);
        }
        
        /* Enhanced Nav Link Animation */
        .nav-link {
            position: relative;
            padding-bottom: 2px;
            transition: color 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(90deg, #C41E3A, #ef5043);
            border-radius: 2px;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }
        
        /* Scrolled navbar with better blur */
        .navbar-scrolled {
            background: rgba(255,255,255,0.95) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .navbar-scrolled .nav-link {
            color: #243b53 !important;
        }
        .navbar-scrolled .nav-link:hover {
            color: #C41E3A !important;
        }
        
        /* Enhanced Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #C41E3A 0%, #a41830 100%);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }
        .btn-primary:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 24px rgba(196, 30, 58, 0.4);
        }
        .btn-primary:active {
            transform: translateY(-1px) scale(1.02);
        }
        
        .btn-outline {
            border: 2px solid currentColor;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .btn-outline::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.1);
            transition: left 0.4s;
        }
        .btn-outline:hover::before {
            left: 0;
        }
        .btn-outline:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(255,255,255,0.1);
        }
        
        /* Enhanced Floating WhatsApp */
        .whatsapp-float {
            animation: pulse-shadow 2s infinite, float 3s ease-in-out infinite;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .whatsapp-float:hover {
            transform: scale(1.1) rotate(5deg);
        }
        @keyframes pulse-shadow {
            0%, 100% { 
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7),
                            0 4px 12px rgba(37, 211, 102, 0.3);
            }
            50% { 
                box-shadow: 0 0 0 12px rgba(37, 211, 102, 0),
                            0 8px 20px rgba(37, 211, 102, 0.4);
            }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }
        
        /* Loading Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        
        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #C41E3A 0%, #ef5043 50%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Shimmer Effect */
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        .shimmer {
            position: relative;
            overflow: hidden;
        }
        .shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }
        
        /* Particle Background Effect */
        .particle-bg {
            position: relative;
            overflow: hidden;
        }
        .particle-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(196, 30, 58, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(245, 158, 11, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(16, 42, 67, 0.1) 0%, transparent 50%);
            animation: particle-float 20s ease-in-out infinite;
        }
        @keyframes particle-float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        
        /* Enhanced Stats Card */
        .stat-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .stat-card:hover {
            transform: translateY(-8px) scale(1.05);
            background: rgba(255, 255, 255, 0.2) !important;
        }
        
        /* Modern Input Focus */
        input:focus, textarea:focus, select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(196, 30, 58, 0.1);
        }
        
        /* Scroll Progress Bar */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #C41E3A, #ef5043, #f59e0b);
            z-index: 9999;
            transition: width 0.1s ease-out;
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased bg-gray-50 text-navy-800">
    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scroll-progress"></div>
    
    <!-- Top Bar -->
    <div class="bg-navy-900 text-white py-2 text-xs sm:text-sm hidden lg:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col xl:flex-row justify-between items-start xl:items-center gap-2 xl:gap-0">
            <div class="flex flex-wrap items-center gap-4 xl:gap-6">
                <span class="flex items-center whitespace-nowrap">
                    <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    +62 878-0890-3993
                </span>
                <span class="flex items-center whitespace-nowrap">
                    <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span class="hidden xl:inline">konikotatangerang7@gmail.com</span>
                    <span class="xl:hidden">konikotatangerang7@gmail.com</span>
                </span>
            </div>
            <div class="flex items-center whitespace-nowrap">
                <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="hidden 2xl:inline">Senin - Jumat: 08:00 - 16:00 WIB</span>
                <span class="2xl:hidden">08:00 - 16:00 WIB</span>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="sticky top-0 w-full z-50 bg-white/95 backdrop-blur-sm border-b border-gray-100 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2 sm:space-x-4 group">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 bg-white rounded-full flex items-center justify-center shadow-md border border-gray-100 overflow-hidden p-1 flex-shrink-0">
                        <img src="{{ asset('images/logo-koni.png') }}" 
                             alt="KONI" 
                             class="w-full h-full object-contain"
                             onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Ccircle cx=%2750%27 cy=%2750%27 r=%2745%27 fill=%27%23C41E3A%27/%3E%3Ctext x=%2750%27 y=%2758%27 text-anchor=%27middle%27 fill=%27white%27 font-size=%2718%27 font-weight=%27bold%27%3EKONI%3C/text%3E%3C/svg%3E';">
                    </div>
                    <div class="hidden sm:block">
                        <h1 class="text-navy-900 font-bold text-lg sm:text-xl leading-tight group-hover:text-primary-600 transition">KONI</h1>
                        <p class="text-navy-500 text-xs sm:text-sm font-medium">Kota Tangerang</p>
                    </div>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-3 xl:space-x-6">
                    <a href="{{ route('home') }}" class="nav-link text-navy-700 font-medium hover:text-primary-600 text-sm xl:text-base {{ request()->routeIs('home') ? 'active text-primary-600' : '' }}">Beranda</a>
                    <a href="{{ route('profil') }}" class="nav-link text-navy-700 font-medium hover:text-primary-600 text-sm xl:text-base {{ request()->routeIs('profil') ? 'active text-primary-600' : '' }}">Profil</a>
                    <a href="{{ route('struktur-organisasi') }}" class="nav-link text-navy-700 font-medium hover:text-primary-600 text-sm xl:text-base hidden xl:inline {{ request()->routeIs('struktur-organisasi') ? 'active text-primary-600' : '' }}">Struktur</a>
                    <a href="{{ route('cabor') }}" class="nav-link text-navy-700 font-medium hover:text-primary-600 text-sm xl:text-base {{ request()->routeIs('cabor*') ? 'active text-primary-600' : '' }}">Cabor</a>
                    <a href="{{ route('berita') }}" class="nav-link text-navy-700 font-medium hover:text-primary-600 text-sm xl:text-base {{ request()->routeIs('berita*') ? 'active text-primary-600' : '' }}">Berita</a>
                    <a href="{{ route('galeri') }}" class="nav-link text-navy-700 font-medium hover:text-primary-600 text-sm xl:text-base {{ request()->routeIs('galeri') ? 'active text-primary-600' : '' }}">Galeri</a>
                    <a href="{{ route('event') }}" class="nav-link text-navy-700 font-medium hover:text-primary-600 text-sm xl:text-base hidden 2xl:inline {{ request()->routeIs('event*') ? 'active text-primary-600' : '' }}">Event</a>
                    <a href="{{ route('pengumuman') }}" class="nav-link text-navy-700 font-medium hover:text-primary-600 text-sm xl:text-base hidden 2xl:inline {{ request()->routeIs('pengumuman*') ? 'active text-primary-600' : '' }}">Pengumuman</a>
                    <a href="{{ route('kontak') }}" class="px-3 xl:px-4 py-2 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition shadow-sm text-xs xl:text-sm whitespace-nowrap">Hubungi</a>
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="px-3 xl:px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition shadow-sm text-xs xl:text-sm whitespace-nowrap">Admin</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 xl:px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition shadow-sm text-xs xl:text-sm whitespace-nowrap">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3 xl:px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition shadow-sm text-xs xl:text-sm whitespace-nowrap">Login</a>
                    @endauth
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-6 h-6 text-navy-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="lg:hidden hidden bg-white border-t border-gray-100">
            <div class="px-4 py-4 space-y-2">
                <a href="{{ route('home') }}" class="block px-4 py-3 text-navy-700 font-medium hover:bg-gray-50 rounded-lg {{ request()->routeIs('home') ? 'bg-primary-50 text-primary-600' : '' }}">Beranda</a>
                <a href="{{ route('profil') }}" class="block px-4 py-3 text-navy-700 font-medium hover:bg-gray-50 rounded-lg {{ request()->routeIs('profil') ? 'bg-primary-50 text-primary-600' : '' }}">Profil</a>
                <a href="{{ route('struktur-organisasi') }}" class="block px-4 py-3 text-navy-700 font-medium hover:bg-gray-50 rounded-lg {{ request()->routeIs('struktur-organisasi') ? 'bg-primary-50 text-primary-600' : '' }}">Struktur Organisasi</a>
                <a href="{{ route('cabor') }}" class="block px-4 py-3 text-navy-700 font-medium hover:bg-gray-50 rounded-lg {{ request()->routeIs('cabor*') ? 'bg-primary-50 text-primary-600' : '' }}">Cabang Olahraga</a>
                <a href="{{ route('berita') }}" class="block px-4 py-3 text-navy-700 font-medium hover:bg-gray-50 rounded-lg {{ request()->routeIs('berita*') ? 'bg-primary-50 text-primary-600' : '' }}">Berita</a>
                <a href="{{ route('galeri') }}" class="block px-4 py-3 text-navy-700 font-medium hover:bg-gray-50 rounded-lg {{ request()->routeIs('galeri') ? 'bg-primary-50 text-primary-600' : '' }}">Galeri</a>
                <a href="{{ route('event') }}" class="block px-4 py-3 text-navy-700 font-medium hover:bg-gray-50 rounded-lg {{ request()->routeIs('event*') ? 'bg-primary-50 text-primary-600' : '' }}">Event</a>
                <a href="{{ route('pengumuman') }}" class="block px-4 py-3 text-navy-700 font-medium hover:bg-gray-50 rounded-lg {{ request()->routeIs('pengumuman*') ? 'bg-primary-50 text-primary-600' : '' }}">Pengumuman</a>
                <a href="{{ route('kontak') }}" class="block px-4 py-3 bg-primary-600 text-white font-medium rounded-lg text-center">Hubungi Kami</a>
                <div class="border-t border-gray-200 pt-2 mt-2">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 bg-green-600 text-white font-medium rounded-lg text-center mb-2">Panel Admin</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="block">
                            @csrf
                            <button type="submit" class="w-full px-4 py-3 bg-gray-600 text-white font-medium rounded-lg text-center">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-3 bg-gray-600 text-white font-medium rounded-lg text-center">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-navy-900 text-white">
        <!-- Main Footer -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                <!-- About -->
                <div class="lg:col-span-1">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center overflow-hidden p-1">
                            <img src="{{ asset('images/logo-koni.png') }}" 
                                 alt="KONI" 
                                 class="w-full h-full object-contain"
                                 onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Ccircle cx=%2750%27 cy=%2750%27 r=%2745%27 fill=%27%23C41E3A%27/%3E%3Ctext x=%2750%27 y=%2758%27 text-anchor=%27middle%27 fill=%27white%27 font-size=%2718%27 font-weight=%27bold%27%3EKONI%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">KONI</h3>
                            <p class="text-navy-300 text-sm">Kota Tangerang</p>
                        </div>
                    </div>
                    <p class="text-navy-300 text-sm leading-relaxed mb-6">
                        Komite Olahraga Nasional Indonesia Kota Tangerang - Membina dan mengembangkan prestasi olahraga Indonesia di tingkat daerah dan nasional.
                    </p>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-navy-800 rounded-lg flex items-center justify-center hover:bg-primary-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-navy-800 rounded-lg flex items-center justify-center hover:bg-primary-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-navy-800 rounded-lg flex items-center justify-center hover:bg-primary-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-navy-800 rounded-lg flex items-center justify-center hover:bg-primary-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="font-semibold text-lg mb-6">Navigasi</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3"></span>Beranda</a></li>
                        <li><a href="{{ route('profil') }}" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3"></span>Profil Kami</a></li>
                        <li><a href="{{ route('struktur-organisasi') }}" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3"></span>Struktur Organisasi</a></li>
                        <li><a href="{{ route('cabor') }}" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3"></span>Cabang Olahraga</a></li>
                        <li><a href="{{ route('berita') }}" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3"></span>Berita</a></li>
                        <li><a href="{{ route('kontak') }}" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-primary-500 rounded-full mr-3"></span>Kontak</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div>
                    <h4 class="font-semibold text-lg mb-6">Layanan</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-secondary-500 rounded-full mr-3"></span>Pendaftaran Atlet</a></li>
                        <li><a href="#" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-secondary-500 rounded-full mr-3"></span>Data Prestasi</a></li>
                        <li><a href="{{ route('pengumuman') }}" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-secondary-500 rounded-full mr-3"></span>Pengumuman</a></li>
                        <li><a href="{{ route('event') }}" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-secondary-500 rounded-full mr-3"></span>Event</a></li>
                        <li><a href="{{ route('galeri') }}" class="text-navy-300 hover:text-white transition flex items-center"><span class="w-1.5 h-1.5 bg-secondary-500 rounded-full mr-3"></span>Galeri</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h4 class="font-semibold text-lg mb-6">Kontak Kami</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start space-x-3">
                            <div class="w-10 h-10 bg-navy-800 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <span class="text-navy-300 text-sm">Jl. Taman Makam Pahlawan Taruna No.72, RT.001/RW.002, Sukaasih, Kec. Tangerang, Kota Tangerang, Banten 15111</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-navy-800 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <span class="text-navy-300 text-sm">+62 878-0890-3993</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-navy-800 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="text-navy-300 text-sm">konikotatangerang7@gmail.com</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Bottom Footer -->
        <div class="border-t border-navy-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <p class="text-navy-400 text-sm">© {{ date('Y') }} KONI Kota Tangerang. Hak Cipta Dilindungi.</p>
                    <div class="flex space-x-6 text-sm">
                        <a href="#" class="text-navy-400 hover:text-white transition">Kebijakan Privasi</a>
                        <a href="#" class="text-navy-400 hover:text-white transition">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/6287808903993" target="_blank" class="whatsapp-float fixed bottom-6 right-6 z-50 bg-green-500 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 transition-transform hover:scale-110">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-cubic',
            offset: 100
        });

        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
        
        // Navbar scroll effect
        let lastScroll = 0;
        const navbar = document.getElementById('navbar');
        
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
            
            lastScroll = currentScroll;
        });
        
        // Scroll progress bar
        window.addEventListener('scroll', function() {
            const scrollProgress = document.getElementById('scroll-progress');
            const windowHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (window.scrollY / windowHeight) * 100;
            scrollProgress.style.width = scrolled + '%';
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Add fade-in animation on load
        window.addEventListener('load', function() {
            document.body.classList.add('fade-in-up');
        });
        
        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Observe all cards and sections
        document.querySelectorAll('.card-hover, section').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(el);
        });
    </script>
    @stack('scripts')
</body>
</html>
