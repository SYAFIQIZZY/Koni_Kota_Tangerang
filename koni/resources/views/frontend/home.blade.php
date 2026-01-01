@extends('layouts.frontend')

@section('title', 'Beranda - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="relative bg-navy-900 overflow-hidden min-h-[90vh] flex items-center particle-bg">
    <!-- Video Background -->
    <div class="absolute inset-0">
        <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover">
            <source src="{{ asset('videos/hero-background.mp4') }}" type="video/mp4">
        </video>
        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-navy-900/95 via-navy-900/80 to-navy-900/60"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-navy-900/90 via-transparent to-navy-900/40"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-24 lg:py-32 xl:py-40">
        <div class="grid lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
            <div data-aos="fade-right">
                <div class="inline-flex items-center px-4 sm:px-5 py-2 sm:py-2.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-white text-xs sm:text-sm font-medium mb-6 sm:mb-8">
                    <span class="w-2 h-2 bg-primary-500 rounded-full mr-2 sm:mr-3 animate-pulse"></span>
                    <span class="hidden sm:inline">Komite Olahraga Nasional Indonesia</span>
                    <span class="sm:hidden">KONI</span>
                </div>
                
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-4 sm:mb-6">
                    Membangun <span class="gradient-text">Prestasi</span><br class="hidden sm:block">
                    Olahraga Indonesia
                </h1>
                
                <p class="text-white/80 text-base sm:text-lg leading-relaxed mb-6 sm:mb-8 max-w-lg">
                    KONI Kota Tangerang berkomitmen mengembangkan dan membina olahraga prestasi melalui pembinaan atlet berkualitas di tingkat nasional dan internasional.
                </p>
                
                <div class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4">
                    <a href="{{ route('profil') }}" class="btn-primary inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 text-white font-semibold rounded-xl shadow-lg text-sm sm:text-base">
                        Pelajari Lebih Lanjut
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="{{ route('cabor') }}" class="btn-outline inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 text-white font-semibold rounded-xl text-sm sm:text-base">
                        Lihat Cabor
                    </a>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="relative mt-8 lg:mt-0" data-aos="fade-left">
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="glass stat-card bg-white/10 backdrop-blur-md border border-white/20 rounded-xl sm:rounded-2xl p-4 sm:p-6 text-center">
                        <div class="w-10 h-10 sm:w-14 sm:h-14 bg-primary-500/20 rounded-lg sm:rounded-xl flex items-center justify-center mx-auto mb-3 sm:mb-4">
                            <svg class="w-5 h-5 sm:w-7 sm:h-7 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <p class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-1">{{ $totalCabor }}</p>
                        <p class="text-white/70 text-xs sm:text-sm">Cabang Olahraga</p>
                    </div>
                    
                    <div class="glass stat-card bg-white/10 backdrop-blur-md border border-white/20 rounded-xl sm:rounded-2xl p-4 sm:p-6 text-center">
                        <div class="w-10 h-10 sm:w-14 sm:h-14 bg-secondary-500/20 rounded-lg sm:rounded-xl flex items-center justify-center mx-auto mb-3 sm:mb-4">
                            <svg class="w-5 h-5 sm:w-7 sm:h-7 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <p class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-1">500+</p>
                        <p class="text-white/70 text-xs sm:text-sm">Atlet Aktif</p>
                    </div>
                    
                    <div class="glass stat-card bg-white/10 backdrop-blur-md border border-white/20 rounded-xl sm:rounded-2xl p-4 sm:p-6 text-center">
                        <div class="w-10 h-10 sm:w-14 sm:h-14 bg-green-500/20 rounded-lg sm:rounded-xl flex items-center justify-center mx-auto mb-3 sm:mb-4">
                            <svg class="w-5 h-5 sm:w-7 sm:h-7 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <p class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-1">120+</p>
                        <p class="text-white/70 text-xs sm:text-sm">Pelatih Bersertifikat</p>
                    </div>
                    
                    <div class="glass stat-card bg-white/10 backdrop-blur-md border border-white/20 rounded-xl sm:rounded-2xl p-4 sm:p-6 text-center">
                        <div class="w-10 h-10 sm:w-14 sm:h-14 bg-purple-500/20 rounded-lg sm:rounded-xl flex items-center justify-center mx-auto mb-3 sm:mb-4">
                            <svg class="w-5 h-5 sm:w-7 sm:h-7 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                        <p class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-1">200+</p>
                        <p class="text-white/70 text-xs sm:text-sm">Prestasi Diraih</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Wave Divider -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#f9fafb"/>
        </svg>
    </div>
</section>

<!-- About Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
            <div data-aos="fade-right" class="order-2 lg:order-1">
                <div class="aspect-[4/3] rounded-xl sm:rounded-2xl overflow-hidden shadow-2xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center p-6 sm:p-8">
                    <img src="{{ asset('images/logo-koni.png') }}" alt="Logo KONI Kota Tangerang" class="w-full max-w-xs h-auto object-contain" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'w-32 h-32 sm:w-48 sm:h-48 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center\'><span class=\'text-4xl sm:text-6xl text-white font-bold\'>KONI</span></div>';">
                </div>
            </div>
            
            <div data-aos="fade-left" class="order-1 lg:order-2">
                <span class="inline-block px-3 sm:px-4 py-1 bg-primary-100 text-primary-700 rounded-full text-xs sm:text-sm font-semibold mb-3 sm:mb-4">Tentang Kami</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-navy-900 mb-4 sm:mb-6">Visi & Misi KONI Kota Tangerang</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-navy-900 text-lg mb-2">Visi</h3>
                            <p class="text-navy-600">Menjadikan Kota Tangerang sebagai kota olahraga terdepan dengan prestasi atlet yang membanggakan di tingkat nasional dan internasional.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-secondary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-navy-900 text-lg mb-2">Misi</h3>
                            <p class="text-navy-600">Mengembangkan dan membina olahraga prestasi melalui pembinaan atlet sejak dini, peningkatan kualitas pelatih, dan penyediaan fasilitas yang memadai.</p>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('profil') }}" class="inline-flex items-center mt-8 text-primary-600 font-semibold hover:text-primary-700 transition group">
                    Selengkapnya
                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Cabor Unggulan Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 sm:mb-12">
            <div data-aos="fade-right">
                <span class="inline-block px-3 sm:px-4 py-1 bg-primary-100 text-primary-700 rounded-full text-xs sm:text-sm font-semibold mb-3 sm:mb-4">Cabang Olahraga</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-navy-900">Cabor Unggulan</h2>
                <p class="text-navy-600 mt-2 max-w-lg text-sm sm:text-base">Cabang olahraga yang aktif dibina di KONI Kota Tangerang</p>
            </div>
            <a href="{{ route('cabor') }}" class="mt-4 md:mt-0 inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition group text-sm sm:text-base" data-aos="fade-left">
                Lihat Semua
                <svg class="w-4 h-4 sm:w-5 sm:h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @forelse($caborUnggulan as $cabor)
            <div class="bg-white border border-gray-200 rounded-2xl p-6 card-hover group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="text-2xl">{{ $cabor->icon ?? '⚽' }}</span>
                    </div>
                    @if($cabor->singkatan)
                    <span class="px-3 py-1 bg-navy-100 text-navy-700 text-xs font-semibold rounded-full">{{ $cabor->singkatan }}</span>
                    @endif
                </div>
                <h3 class="text-xl font-bold text-navy-900 mb-3 group-hover:text-primary-600 transition">{{ $cabor->nama }}</h3>
                @if($cabor->lokasi_latihan)
                <p class="text-navy-600 text-sm flex items-center mb-2">
                    <svg class="w-4 h-4 mr-2 text-navy-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ $cabor->lokasi_latihan }}
                </p>
                @endif
                @if($cabor->jadwal_latihan)
                <p class="text-navy-600 text-sm flex items-center">
                    <svg class="w-4 h-4 mr-2 text-navy-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $cabor->jadwal_latihan }}
                </p>
                @endif
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-navy-500">Belum ada cabang olahraga unggulan</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Berita Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 sm:mb-12">
            <div data-aos="fade-right">
                <span class="inline-block px-3 sm:px-4 py-1 bg-primary-100 text-primary-700 rounded-full text-xs sm:text-sm font-semibold mb-3 sm:mb-4">Berita</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-navy-900">Berita Terbaru</h2>
                <p class="text-navy-600 mt-2 text-sm sm:text-base">Update terkini dari KONI Kota Tangerang</p>
            </div>
            <a href="{{ route('berita') }}" class="mt-4 md:mt-0 inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition group text-sm sm:text-base" data-aos="fade-left">
                Lihat Semua
                <svg class="w-4 h-4 sm:w-5 sm:h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @forelse($beritaTerbaru as $berita)
            <article class="bg-white rounded-2xl overflow-hidden shadow-sm card-hover group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="aspect-[16/10] bg-gray-200 relative overflow-hidden">
                    @if($berita->gambar)
                    <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-navy-700 to-navy-900">
                        <svg class="w-16 h-16 text-navy-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    @endif
                    <span class="absolute top-4 left-4 px-3 py-1 bg-primary-600 text-white text-xs font-semibold rounded-full uppercase">
                        {{ $berita->kategori }}
                    </span>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-navy-500 text-sm mb-3">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $berita->tanggal_publikasi->format('d M Y') }}
                    </div>
                    <h3 class="text-lg font-bold text-navy-900 mb-3 line-clamp-2 group-hover:text-primary-600 transition">{{ $berita->judul }}</h3>
                    <p class="text-navy-600 text-sm mb-4 line-clamp-2">{{ $berita->ringkasan ?? Str::limit(strip_tags($berita->konten), 100) }}</p>
                    <a href="{{ route('berita.detail', $berita->slug) }}" class="inline-flex items-center text-primary-600 font-semibold text-sm hover:text-primary-700 transition group/link">
                        Baca Selengkapnya
                        <svg class="w-4 h-4 ml-1 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-navy-500">Belum ada berita terbaru</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Pengumuman Section -->
@if($pengumumanAktif->count() > 0)
<section class="py-12 sm:py-16 lg:py-20 bg-navy-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-12" data-aos="fade-up">
            <span class="inline-block px-3 sm:px-4 py-1 bg-white/10 text-white rounded-full text-xs sm:text-sm font-semibold mb-3 sm:mb-4">Pengumuman</span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white">Pengumuman Terbaru</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @foreach($pengumumanAktif as $pengumuman)
            <a href="{{ route('pengumuman.detail', $pengumuman->slug) }}" class="bg-white/5 backdrop-blur border border-white/10 rounded-xl p-6 hover:bg-white/10 transition group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-{{ $pengumuman->is_important ? 'red' : 'primary' }}-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-{{ $pengumuman->is_important ? 'red' : 'primary' }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                    </div>
                    <div>
                        @if($pengumuman->is_important)
                        <span class="inline-block px-2 py-0.5 bg-red-500 text-white text-xs font-semibold rounded mb-2">PENTING</span>
                        @endif
                        <h3 class="font-semibold text-white mb-1 group-hover:text-primary-300 transition line-clamp-2">{{ $pengumuman->judul }}</h3>
                        <p class="text-navy-400 text-sm">{{ $pengumuman->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        <div class="text-center mt-10" data-aos="fade-up">
            <a href="{{ route('pengumuman') }}" class="inline-flex items-center px-6 py-3 bg-white text-navy-900 font-semibold rounded-xl hover:bg-gray-100 transition">
                Lihat Semua Pengumuman
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-2xl sm:rounded-3xl p-6 sm:p-8 md:p-12 lg:p-16 relative overflow-hidden" data-aos="fade-up">
            <!-- Pattern -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <defs>
                        <pattern id="cta-grid" width="10" height="10" patternUnits="userSpaceOnUse">
                            <circle cx="5" cy="5" r="1" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#cta-grid)"/>
                </svg>
            </div>
            
            <div class="relative text-center max-w-2xl mx-auto">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-3 sm:mb-4">Butuh Informasi Lebih Lanjut?</h2>
                <p class="text-white/80 text-base sm:text-lg mb-6 sm:mb-8">Tim KONI Kota Tangerang siap membantu Anda. Hubungi kami untuk konsultasi dan informasi seputar olahraga.</p>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
                    <a href="https://wa.me/6287808903993" target="_blank" class="inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 bg-white text-primary-600 font-semibold rounded-xl hover:bg-gray-100 transition shadow-lg text-sm sm:text-base">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <span class="hidden sm:inline">Hubungi via WhatsApp</span>
                        <span class="sm:hidden">WhatsApp</span>
                    </a>
                    <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 bg-transparent border-2 border-white text-white font-semibold rounded-xl hover:bg-white/10 transition text-sm sm:text-base">
                        Halaman Kontak
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
