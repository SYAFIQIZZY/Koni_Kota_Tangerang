@extends('layouts.frontend')

@section('title', $berita->judul . ' - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
        <span class="inline-block px-4 py-2 bg-white/20 backdrop-blur-lg rounded-full text-white text-sm font-medium mb-4 uppercase">
            {{ $berita->kategori }}
        </span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4">{{ $berita->judul }}</h1>
        <div class="flex items-center space-x-4 text-white/80">
            <span>📅 {{ $berita->tanggal_publikasi->format('d F Y') }}</span>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($berita->gambar)
        <div class="mb-10 -mt-20 relative z-10" data-aos="fade-up">
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full rounded-2xl shadow-2xl">
        </div>
        @endif
        
        <article class="prose prose-lg max-w-none" data-aos="fade-up">
            {!! $berita->konten !!}
        </article>
        
        <!-- Share -->
        <div class="mt-12 pt-8 border-t border-gray-200">
            <p class="text-gray-600 font-semibold mb-4">Bagikan Berita:</p>
            <div class="flex space-x-4">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                    <span>f</span>
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($berita->judul) }}" target="_blank" class="w-10 h-10 bg-sky-500 text-white rounded-full flex items-center justify-center hover:bg-sky-600 transition">
                    <span>𝕏</span>
                </a>
                <a href="https://wa.me/?text={{ urlencode($berita->judul . ' ' . request()->url()) }}" target="_blank" class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition">
                    <span>W</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Related News -->
@if($beritaLainnya->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Berita Lainnya</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($beritaLainnya as $news)
            <article class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
                <div class="aspect-video bg-gray-200 relative overflow-hidden">
                    @if($news->gambar)
                    <img src="{{ asset('storage/' . $news->gambar) }}" alt="{{ $news->judul }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-400 to-primary-600">
                        <span class="text-4xl">📰</span>
                    </div>
                    @endif
                </div>
                <div class="p-6">
                    <p class="text-gray-500 text-sm mb-2">{{ $news->tanggal_publikasi->format('d M Y') }}</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2">{{ $news->judul }}</h3>
                    <a href="{{ route('berita.detail', $news->slug) }}" class="text-primary-600 font-semibold hover:text-primary-700 transition">
                        Baca Selengkapnya →
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

