<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - KONI Kota Tangerang</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'jakarta': ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            scroll-behavior: smooth;
        }
        
        /* Modern Glassmorphism for Admin */
        .glass-admin {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Enhanced Sidebar Link */
        .sidebar-link {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #2563eb, #3b82f6);
            transform: scaleY(0);
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .sidebar-link:hover::before, .sidebar-link.active::before {
            transform: scaleY(1);
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.1), rgba(59, 130, 246, 0.05));
            color: #2563eb;
            transform: translateX(4px);
        }
        .sidebar-link.active {
            border-right: 3px solid #2563eb;
            font-weight: 600;
        }
        
        /* Modern Card Hover */
        .admin-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .admin-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(37, 99, 235, 0.05), transparent);
            transition: left 0.5s;
        }
        .admin-card:hover::before {
            left: 100%;
        }
        .admin-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0,0,0,0.15), 0 0 0 1px rgba(37, 99, 235, 0.1);
        }
        
        /* Enhanced Button */
        .btn-admin {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .btn-admin::before {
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
        .btn-admin:hover::before {
            width: 300px;
            height: 300px;
        }
        .btn-admin:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);
        }
        
        /* Table Row Hover */
        .table-row {
            transition: all 0.3s ease;
        }
        .table-row:hover {
            background: rgba(37, 99, 235, 0.05);
            transform: scale(1.01);
        }
        
        /* Input Focus */
        input:focus, textarea:focus, select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            border-color: #2563eb;
        }
        
        /* Scroll Progress */
        .scroll-progress-admin {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #2563eb, #3b82f6, #60a5fa);
            z-index: 9999;
            transition: width 0.1s ease-out;
        }
        
        /* Fade In Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        
        /* Sidebar Animation */
        @media (max-width: 1023px) {
            #sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                box-shadow: 4px 0 24px rgba(0,0,0,0.1);
            }
            #sidebar.open {
                transform: translateX(0);
            }
            #sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.5);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
                z-index: 40;
                transition: opacity 0.3s;
            }
            #sidebar-overlay.open {
                display: block;
                animation: fadeIn 0.3s;
            }
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
        }
        @media (min-width: 1024px) {
            #sidebar {
                transform: translateX(0) !important;
            }
        }
        
        /* Header Glass Effect */
        .header-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
    </style>
    @stack('styles')
</head>
<body class="font-jakarta antialiased bg-gradient-to-br from-gray-50 via-gray-100 to-gray-50">
    <!-- Scroll Progress Bar -->
    <div class="scroll-progress-admin" id="scroll-progress-admin"></div>
    
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" onclick="toggleSidebar()"></div>
    
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 glass-admin shadow-xl fixed h-full z-50 lg:z-30 lg:translate-x-0 -translate-x-full transition-transform duration-300" id="sidebar">
            <div class="p-4 sm:p-6 border-b border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 sm:space-x-3 flex-1" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <div class="w-9 h-9 sm:w-11 sm:h-11 bg-white rounded-lg sm:rounded-xl flex items-center justify-center shadow-sm border border-gray-100 overflow-hidden flex-shrink-0">
                        <img src="{{ asset('images/logo-koni.png') }}" 
                             alt="KONI" 
                             class="w-7 h-7 sm:w-9 sm:h-9 object-contain"
                             onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Ccircle cx=%2750%27 cy=%2750%27 r=%2745%27 fill=%27%23C41E3A%27/%3E%3Ctext x=%2750%27 y=%2758%27 text-anchor=%27middle%27 fill=%27white%27 font-size=%2718%27 font-weight=%27bold%27%3EKONI%3C/text%3E%3C/svg%3E';">
                    </div>
                    <div class="min-w-0">
                        <h1 class="font-bold text-gray-900 text-base sm:text-lg truncate">KONI Admin</h1>
                        <p class="text-gray-500 text-xs truncate">Kota Tangerang</p>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="lg:hidden p-1 rounded hover:bg-gray-100 ml-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <nav class="p-3 sm:p-4 space-y-1 overflow-y-auto max-h-[calc(100vh-120px)]">
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-gray-600' }}" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">📊</span>
                    <span class="font-medium text-sm sm:text-base">Dashboard</span>
                </a>
                
                <div class="pt-3 sm:pt-4 pb-2">
                    <p class="px-3 sm:px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Konten</p>
                </div>
                
                <a href="{{ route('admin.berita.index') }}" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg {{ request()->routeIs('admin.berita.*') ? 'active' : 'text-gray-600' }}" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">📰</span>
                    <span class="font-medium text-sm sm:text-base">Berita</span>
                </a>
                
                <a href="{{ route('admin.galeri.index') }}" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg {{ request()->routeIs('admin.galeri.*') ? 'active' : 'text-gray-600' }}" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">📷</span>
                    <span class="font-medium text-sm sm:text-base">Galeri</span>
                </a>
                
                <a href="{{ route('admin.pengumuman.index') }}" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg {{ request()->routeIs('admin.pengumuman.*') ? 'active' : 'text-gray-600' }}" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">📢</span>
                    <span class="font-medium text-sm sm:text-base">Pengumuman</span>
                </a>
                
                <a href="{{ route('admin.event.index') }}" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg {{ request()->routeIs('admin.event.*') ? 'active' : 'text-gray-600' }}" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">🏆</span>
                    <span class="font-medium text-sm sm:text-base">Event</span>
                </a>
                
                <a href="{{ route('admin.struktur.index') }}" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg {{ request()->routeIs('admin.struktur.*') ? 'active' : 'text-gray-600' }}" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">🗂️</span>
                    <span class="font-medium text-sm sm:text-base">Struktur Organisasi</span>
                </a>
                @endif

                <a href="{{ route('admin.cabor.index') }}" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg {{ request()->routeIs('admin.cabor.*') ? 'active' : 'text-gray-600' }}" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">⚽</span>
                    <span class="font-medium text-sm sm:text-base">Cabang Olahraga</span>
                </a>
                
                <div class="pt-3 sm:pt-4 pb-2">
                    <p class="px-3 sm:px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Pengaturan</p>
                </div>
                
                <a href="{{ route('admin.profile.edit') }}" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg {{ request()->routeIs('admin.profile.*') ? 'active' : 'text-gray-600' }}" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">👤</span>
                    <span class="font-medium text-sm sm:text-base">Edit Profil</span>
                </a>
                
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.user.index') }}" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg {{ request()->routeIs('admin.user.*') ? 'active' : 'text-gray-600' }}" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">👥</span>
                    <span class="font-medium text-sm sm:text-base">Kelola User</span>
                </a>
                @endif
                
                <div class="pt-3 sm:pt-4 pb-2">
                    <p class="px-3 sm:px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Lainnya</p>
                </div>
                
                <a href="{{ route('home') }}" target="_blank" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg text-gray-600" onclick="if(window.innerWidth < 1024) toggleSidebar()">
                    <span class="text-lg sm:text-xl">🌐</span>
                    <span class="font-medium text-sm sm:text-base">Lihat Website</span>
                </a>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link flex items-center space-x-2 sm:space-x-3 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg text-gray-600 w-full text-left">
                        <span class="text-lg sm:text-xl">🚪</span>
                        <span class="font-medium text-sm sm:text-base">Logout</span>
                    </button>
                </form>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Top Bar -->
            <header class="header-glass shadow-sm sticky top-0 z-20">
                <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-3 sm:space-x-4">
                        <!-- Mobile Menu Button -->
                        <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition">
                            <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <div>
                            <h2 class="text-lg sm:text-xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 sm:space-x-4">
                        <span class="text-gray-600 text-sm sm:text-base hidden sm:inline">Halo, {{ auth()->user()->name }}</span>
                        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-primary-600 font-semibold text-sm sm:text-base">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-8">
                <!-- Flash Messages -->
                @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
                @endif
                
                @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
                @endif
                
                @if($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
        }
        
        // Scroll progress bar
        window.addEventListener('scroll', function() {
            const scrollProgress = document.getElementById('scroll-progress-admin');
            const windowHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (window.scrollY / windowHeight) * 100;
            if (scrollProgress) {
                scrollProgress.style.width = scrolled + '%';
            }
        });
        
        // Fade in on load
        window.addEventListener('load', function() {
            document.body.classList.add('fade-in-up');
        });
        
        // Intersection Observer for animations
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
        
        // Observe cards and tables
        document.querySelectorAll('.admin-card, table tbody tr').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(el);
        });
    </script>
    @stack('scripts')
</body>
</html>

