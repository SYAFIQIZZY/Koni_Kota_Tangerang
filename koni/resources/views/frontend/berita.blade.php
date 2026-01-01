@extends('layouts.frontend')

@section('title', 'Berita - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Berita</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Update terkini dari dunia olahraga Kota Tangerang</p>
    </div>
</section>

<!-- Berita List Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @forelse($beritas as $berita)
            <article class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="aspect-video bg-gray-200 relative overflow-hidden">
                    @if($berita->gambar)
                    <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-400 to-primary-600">
                        <span class="text-6xl">📰</span>
                    </div>
                    @endif
                    <span class="absolute top-4 left-4 px-3 py-1 bg-primary-600 text-white text-xs font-semibold rounded-full uppercase">
                        {{ $berita->kategori }}
                    </span>
                </div>
                <div class="p-6">
                    <p class="text-gray-500 text-sm mb-2">{{ $berita->tanggal_publikasi->format('d M Y') }}</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2">{{ $berita->judul }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $berita->ringkasan ?? Str::limit(strip_tags($berita->konten), 120) }}</p>
                    <a href="{{ route('berita.detail', $berita->slug) }}" class="inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition">
                        Baca Selengkapnya
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-3 text-center py-16">
                <span class="text-6xl mb-4 block">📰</span>
                <p class="text-gray-500 text-lg">Belum ada berita tersedia</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $beritas->links() }}
        </div>
    </div>
</section>
@endsection

