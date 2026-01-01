@extends('layouts.frontend')

@section('title', 'Pengumuman - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Pengumuman</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Informasi dan pengumuman resmi dari KONI Kota Tangerang</p>
    </div>
</section>

<!-- Pengumuman List Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-6">
            @forelse($pengumumen as $pengumuman)
            <a href="{{ route('pengumuman.detail', $pengumuman->slug) }}" class="block bg-white rounded-2xl p-6 shadow-lg card-hover {{ $pengumuman->is_important ? 'border-l-4 border-red-500' : '' }}" data-aos="fade-up">
                <div class="flex items-start space-x-4">
                    <div class="w-14 h-14 bg-{{ $pengumuman->is_important ? 'red' : 'primary' }}-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-3xl">{{ $pengumuman->is_important ? '🔔' : '📢' }}</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            @if($pengumuman->is_important)
                            <span class="px-2 py-1 bg-red-500 text-white text-xs font-semibold rounded">PENTING</span>
                            @endif
                            <span class="text-gray-500 text-sm">{{ $pengumuman->created_at->format('d M Y') }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $pengumuman->judul }}</h3>
                        <p class="text-gray-600 text-sm line-clamp-2">{{ Str::limit(strip_tags($pengumuman->konten), 150) }}</p>
                        @if($pengumuman->file)
                        <div class="flex items-center mt-3">
                            <span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 text-sm font-medium rounded-lg">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zM6 20V4h7v5h5v11H6z"/>
                                </svg>
                                PDF Tersedia
                            </span>
                        </div>
                        @endif
                    </div>
                    <svg class="w-6 h-6 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
            @empty
            <div class="text-center py-16">
                <span class="text-6xl mb-4 block">📢</span>
                <p class="text-gray-500 text-lg">Belum ada pengumuman tersedia</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $pengumumen->links() }}
        </div>
    </div>
</section>
@endsection

