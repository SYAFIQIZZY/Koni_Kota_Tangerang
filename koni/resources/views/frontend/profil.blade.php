@extends('layouts.frontend')

@section('title', 'Profil - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Profil Kami</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Mengenal lebih dekat KONI Kota Tangerang dan komitmen kami dalam memajukan olahraga</p>
    </div>
</section>

<!-- About Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
            <div data-aos="fade-right">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Tentang KONI</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-6">Komite Olahraga Nasional Indonesia</h2>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    KONI Kota Tangerang merupakan organisasi olahraga yang bertugas mengkoordinasikan dan membina kegiatan olahraga prestasi di wilayah Kota Tangerang. Sebagai bagian dari sistem keolahragaan nasional, KONI Kota Tangerang berperan penting dalam mencetak atlet-atlet berprestasi.
                </p>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Dengan dukungan berbagai cabang olahraga yang tergabung, kami berkomitmen untuk terus mengembangkan potensi olahraga di Kota Tangerang melalui pembinaan yang sistematis dan berkelanjutan.
                </p>
                <div class="grid grid-cols-3 gap-3 sm:gap-4">
                    <div class="stat-card text-center p-3 sm:p-4 bg-primary-50 rounded-lg sm:rounded-xl">
                        <p class="text-2xl sm:text-3xl font-bold text-primary-600">58</p>
                        <p class="text-gray-600 text-xs sm:text-sm">Cabang Olahraga</p>
                    </div>
                    <div class="stat-card text-center p-3 sm:p-4 bg-green-50 rounded-lg sm:rounded-xl">
                        <p class="text-2xl sm:text-3xl font-bold text-green-600">3</p>
                        <p class="text-gray-600 text-xs sm:text-sm">Badan Fungsional</p>
                    </div>
                    <div class="stat-card text-center p-3 sm:p-4 bg-secondary-50 rounded-lg sm:rounded-xl">
                        <p class="text-2xl sm:text-3xl font-bold text-secondary-600">500+</p>
                        <p class="text-gray-600 text-xs sm:text-sm">Atlet Binaan</p>
                    </div>
                </div>
            </div>
            <div data-aos="fade-left">
                <div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-2xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center p-8">
                    <img src="{{ asset('images/logo-koni.png') }}" alt="Logo KONI Kota Tangerang" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Ccircle cx=%2750%27 cy=%2750%27 r=%2745%27 fill=%27%23C41E3A%27/%3E%3Ctext x=%2750%27 y=%2758%27 text-anchor=%27middle%27 fill=%27white%27 font-size=%2718%27 font-weight=%27bold%27%3EKONI%3C/text%3E%3C/svg%3E';">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-12 lg:mb-16" data-aos="fade-up">
            <span class="text-primary-600 font-semibold text-xs sm:text-sm uppercase tracking-wider">Visi & Misi</span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mt-2">Visi & Misi KONI 2025</h2>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-6 sm:gap-8">
            <!-- Visi Card -->
            <div class="bg-gradient-to-br from-navy-800 to-navy-900 rounded-xl sm:rounded-2xl p-6 sm:p-8 lg:p-10 shadow-xl" data-aos="fade-right">
                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl sm:rounded-2xl flex items-center justify-center mb-6 sm:mb-8 shadow-lg">
                    <span class="text-4xl sm:text-5xl">🎯</span>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-white mb-4 sm:mb-6">Visi KONI 2025</h3>
                <p class="text-white/90 text-base sm:text-lg leading-relaxed">
                    Mewujudkan KONI sebagai organisasi yang <span class="text-primary-400 font-semibold">solid</span>, <span class="text-primary-400 font-semibold">profesional</span>, dan <span class="text-primary-400 font-semibold">independen</span> untuk membangun prestasi olahraga nasional hingga meraih prestasi di tingkat dunia.
                </p>
                <div class="mt-6 sm:mt-8 flex items-center space-x-3 sm:space-x-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/10 rounded-full flex items-center justify-center">
                        <span class="text-xl sm:text-2xl">🏆</span>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/10 rounded-full flex items-center justify-center">
                        <span class="text-xl sm:text-2xl">🌍</span>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/10 rounded-full flex items-center justify-center">
                        <span class="text-xl sm:text-2xl">⭐</span>
                    </div>
                </div>
            </div>
            
            <!-- Misi Card -->
            <div class="bg-white rounded-xl sm:rounded-2xl p-6 sm:p-8 lg:p-10 shadow-xl border border-gray-100" data-aos="fade-left">
                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-accent-500 to-accent-600 rounded-xl sm:rounded-2xl flex items-center justify-center mb-6 sm:mb-8 shadow-lg">
                    <span class="text-4xl sm:text-5xl">🚀</span>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-4 sm:mb-6">Misi KONI 2025</h3>
                <ul class="space-y-4 sm:space-y-5">
                    <li class="flex items-start group">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-primary-100 rounded-lg flex items-center justify-center mr-3 sm:mr-4 flex-shrink-0 group-hover:bg-primary-500 transition">
                            <span class="text-primary-600 font-bold text-sm sm:text-base group-hover:text-white transition">1</span>
                        </div>
                        <p class="text-gray-700 leading-relaxed text-sm sm:text-base">Meningkatkan kualitas pembinaan atlet nasional</p>
                    </li>
                    <li class="flex items-start group">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3 sm:mr-4 flex-shrink-0 group-hover:bg-green-500 transition">
                            <span class="text-green-600 font-bold text-sm sm:text-base group-hover:text-white transition">2</span>
                        </div>
                        <p class="text-gray-700 leading-relaxed text-sm sm:text-base">Menyelenggarakan kompetisi olahraga tingkat nasional dan internasional</p>
                    </li>
                    <li class="flex items-start group">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3 sm:mr-4 flex-shrink-0 group-hover:bg-purple-500 transition">
                            <span class="text-purple-600 font-bold text-sm sm:text-base group-hover:text-white transition">3</span>
                        </div>
                        <p class="text-gray-700 leading-relaxed text-sm sm:text-base">Mendorong inovasi dan profesionalisme dalam dunia olahraga</p>
                    </li>
                    <li class="flex items-start group">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-accent-100 rounded-lg flex items-center justify-center mr-3 sm:mr-4 flex-shrink-0 group-hover:bg-accent-500 transition">
                            <span class="text-accent-600 font-bold text-sm sm:text-base group-hover:text-white transition">4</span>
                        </div>
                        <p class="text-gray-700 leading-relaxed text-sm sm:text-base">Memperluas kolaborasi dengan sektor publik dan swasta</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA Struktur Organisasi -->
<section class="py-12 sm:py-16 bg-gradient-to-r from-primary-600 to-primary-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6" data-aos="fade-up">
            <div class="text-white text-center md:text-left">
                <h3 class="text-xl sm:text-2xl font-bold mb-2">Lihat Struktur Organisasi</h3>
                <p class="text-white/80 text-sm sm:text-base">Kenali pengurus KONI Kota Tangerang periode 2021-2025</p>
            </div>
            <a href="{{ route('struktur-organisasi') }}" class="px-6 sm:px-8 py-3 sm:py-4 bg-white text-primary-600 font-bold rounded-xl hover:bg-gray-100 transition shadow-lg flex items-center text-sm sm:text-base whitespace-nowrap">
                <span>Struktur Organisasi</span>
                <svg class="w-4 h-4 sm:w-5 sm:h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Sejarah Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-2xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center p-8">
                    <img src="{{ asset('images/logo-koni.png') }}" alt="Logo KONI Kota Tangerang" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Ccircle cx=%2750%27 cy=%2750%27 r=%2745%27 fill=%27%23C41E3A%27/%3E%3Ctext x=%2750%27 y=%2758%27 text-anchor=%27middle%27 fill=%27white%27 font-size=%2718%27 font-weight=%27bold%27%3EKONI%3C/text%3E%3C/svg%3E';">
                </div>
            </div>
            <div data-aos="fade-left">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Sejarah</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-6">Perjalanan KONI Kota Tangerang</h2>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    KONI Kota Tangerang didirikan sebagai wadah koordinasi seluruh kegiatan olahraga prestasi di wilayah Kota Tangerang. Sejak berdirinya, KONI telah berhasil mencetak berbagai atlet berprestasi yang mengharumkan nama daerah di tingkat provinsi dan nasional.
                </p>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Dengan semangat "Olahraga Membangun Karakter Bangsa", KONI Kota Tangerang terus berkomitmen untuk mengembangkan potensi olahraga melalui pembinaan yang profesional dan terstruktur.
                </p>
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center">
                        <span class="text-3xl">🏆</span>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">200+ Prestasi</p>
                        <p class="text-gray-600 text-sm">Diraih sejak berdirinya</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
