@extends('layouts.frontend')

@section('title', 'Cabang Olahraga - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Cabang Olahraga</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Berbagai cabang olahraga yang dibina di bawah koordinasi KONI Kota Tangerang</p>
        
        <!-- Statistics -->
        <div class="flex flex-wrap justify-center gap-6 mt-8">
            <div class="glass stat-card bg-white/10 backdrop-blur-md rounded-xl px-6 py-3 border border-white/20">
                <span class="text-3xl font-bold text-white">{{ $caborPermainan->count() + $caborTerukur->count() + $caborBeladiri->count() + $caborKonsentrasi->count() }}</span>
                <span class="text-white/80 ml-2">Cabang Olahraga</span>
            </div>
            <div class="glass stat-card bg-white/10 backdrop-blur-md rounded-xl px-6 py-3 border border-white/20">
                <span class="text-3xl font-bold text-white">{{ $badanFungsional->count() }}</span>
                <span class="text-white/80 ml-2">Badan Fungsional</span>
            </div>
        </div>
    </div>
</section>

<!-- Navigation Tabs -->
<section class="bg-gray-100 sticky top-16 sm:top-20 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex overflow-x-auto py-3 sm:py-4 gap-2 scrollbar-hide">
            <a href="#permainan" class="flex-shrink-0 px-3 sm:px-4 lg:px-5 py-2 sm:py-2.5 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition text-xs sm:text-sm">
                <span class="hidden sm:inline">🎮 Permainan</span>
                <span class="sm:hidden">🎮</span>
                <span class="ml-1">({{ $caborPermainan->count() }})</span>
            </a>
            <a href="#terukur" class="flex-shrink-0 px-3 sm:px-4 lg:px-5 py-2 sm:py-2.5 bg-white text-gray-700 rounded-lg font-medium hover:bg-primary-50 hover:text-primary-600 transition shadow-sm text-xs sm:text-sm">
                <span class="hidden sm:inline">⏱️ Terukur</span>
                <span class="sm:hidden">⏱️</span>
                <span class="ml-1">({{ $caborTerukur->count() }})</span>
            </a>
            <a href="#beladiri" class="flex-shrink-0 px-3 sm:px-4 lg:px-5 py-2 sm:py-2.5 bg-white text-gray-700 rounded-lg font-medium hover:bg-primary-50 hover:text-primary-600 transition shadow-sm text-xs sm:text-sm">
                <span class="hidden sm:inline">🥋 Beladiri</span>
                <span class="sm:hidden">🥋</span>
                <span class="ml-1">({{ $caborBeladiri->count() }})</span>
            </a>
            <a href="#konsentrasi" class="flex-shrink-0 px-3 sm:px-4 lg:px-5 py-2 sm:py-2.5 bg-white text-gray-700 rounded-lg font-medium hover:bg-primary-50 hover:text-primary-600 transition shadow-sm text-xs sm:text-sm">
                <span class="hidden sm:inline">🎯 Konsentrasi</span>
                <span class="sm:hidden">🎯</span>
                <span class="ml-1">({{ $caborKonsentrasi->count() }})</span>
            </a>
            <a href="#fungsional" class="flex-shrink-0 px-3 sm:px-4 lg:px-5 py-2 sm:py-2.5 bg-white text-gray-700 rounded-lg font-medium hover:bg-primary-50 hover:text-primary-600 transition shadow-sm text-xs sm:text-sm">
                <span class="hidden sm:inline">🏛️ Badan Fungsional</span>
                <span class="sm:hidden">🏛️</span>
                <span class="ml-1">({{ $badanFungsional->count() }})</span>
            </a>
        </div>
    </div>
</section>

<!-- Cabang Olahraga Permainan -->
<section id="permainan" class="py-16 bg-white scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center mb-8" data-aos="fade-up">
            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                <span class="text-3xl">🎮</span>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Cabang Olahraga Permainan</h2>
                <p class="text-gray-600">{{ $caborPermainan->count() }} Cabang Olahraga</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
            @foreach($caborPermainan as $cabor)
            <a href="{{ route('cabor.detail', $cabor->slug) }}" class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-5 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 group border border-gray-200" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:bg-blue-500 transition">
                        <span class="text-2xl group-hover:scale-110 transition">{{ $cabor->icon ?? '⚽' }}</span>
                    </div>
                    @if($cabor->is_unggulan)
                    <span class="px-2 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-md">⭐ Unggulan</span>
                    @endif
                </div>
                <h3 class="font-bold text-gray-900 group-hover:text-primary-600 transition">{{ $cabor->nama }}</h3>
                <span class="text-sm text-primary-600 font-medium">{{ $cabor->singkatan }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Cabang Olahraga Terukur -->
<section id="terukur" class="py-16 bg-gray-50 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center mb-8" data-aos="fade-up">
            <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mr-4">
                <span class="text-3xl">⏱️</span>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Cabang Olahraga Terukur</h2>
                <p class="text-gray-600">{{ $caborTerukur->count() }} Cabang Olahraga</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
            @foreach($caborTerukur as $cabor)
            <a href="{{ route('cabor.detail', $cabor->slug) }}" class="bg-white rounded-xl p-5 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 group border border-gray-200" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center shadow-sm group-hover:bg-green-500 transition">
                        <span class="text-2xl group-hover:scale-110 transition">{{ $cabor->icon ?? '🏃' }}</span>
                    </div>
                    @if($cabor->is_unggulan)
                    <span class="px-2 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-md">⭐ Unggulan</span>
                    @endif
                </div>
                <h3 class="font-bold text-gray-900 group-hover:text-green-600 transition">{{ $cabor->nama }}</h3>
                <span class="text-sm text-green-600 font-medium">{{ $cabor->singkatan }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Cabang Olahraga Beladiri -->
<section id="beladiri" class="py-16 bg-white scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center mb-8" data-aos="fade-up">
            <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center mr-4">
                <span class="text-3xl">🥋</span>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Cabang Olahraga Beladiri</h2>
                <p class="text-gray-600">{{ $caborBeladiri->count() }} Cabang Olahraga</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
            @foreach($caborBeladiri as $cabor)
            <a href="{{ route('cabor.detail', $cabor->slug) }}" class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-5 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 group border border-gray-200" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:bg-red-500 transition">
                        <span class="text-2xl group-hover:scale-110 transition">{{ $cabor->icon ?? '🥋' }}</span>
                    </div>
                    @if($cabor->is_unggulan)
                    <span class="px-2 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-md">⭐ Unggulan</span>
                    @endif
                </div>
                <h3 class="font-bold text-gray-900 group-hover:text-red-600 transition">{{ $cabor->nama }}</h3>
                <span class="text-sm text-red-600 font-medium">{{ $cabor->singkatan }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Cabang Olahraga Konsentrasi -->
<section id="konsentrasi" class="py-16 bg-gray-50 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center mb-8" data-aos="fade-up">
            <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                <span class="text-3xl">🎯</span>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Cabang Olahraga Konsentrasi</h2>
                <p class="text-gray-600">{{ $caborKonsentrasi->count() }} Cabang Olahraga</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
            @foreach($caborKonsentrasi as $cabor)
            <a href="{{ route('cabor.detail', $cabor->slug) }}" class="bg-white rounded-xl p-5 hover:shadow-lg hover:scale-[1.02] transition-all duration-300 group border border-gray-200" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center shadow-sm group-hover:bg-purple-500 transition">
                        <span class="text-2xl group-hover:scale-110 transition">{{ $cabor->icon ?? '🎯' }}</span>
                    </div>
                    @if($cabor->is_unggulan)
                    <span class="px-2 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-md">⭐ Unggulan</span>
                    @endif
                </div>
                <h3 class="font-bold text-gray-900 group-hover:text-purple-600 transition">{{ $cabor->nama }}</h3>
                <span class="text-sm text-purple-600 font-medium">{{ $cabor->singkatan }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Badan Fungsional -->
<section id="fungsional" class="py-16 bg-navy-900 scroll-mt-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center mb-8" data-aos="fade-up">
            <div class="w-14 h-14 bg-white/10 rounded-xl flex items-center justify-center mr-4">
                <span class="text-3xl">🏛️</span>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-white">Badan Fungsional</h2>
                <p class="text-white/70">{{ $badanFungsional->count() }} Badan</p>
            </div>
        </div>
        
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($badanFungsional as $badan)
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <div class="flex items-center mb-4">
                    <div class="w-14 h-14 bg-primary-500/20 rounded-xl flex items-center justify-center mr-4">
                        <span class="text-3xl">{{ $badan->icon ?? '🏛️' }}</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-lg">{{ $badan->nama }}</h3>
                        <span class="text-primary-300 font-medium">{{ $badan->singkatan }}</span>
                    </div>
                </div>
                @if($badan->deskripsi)
                <p class="text-white/70 text-sm">{{ $badan->deskripsi }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
@endsection
