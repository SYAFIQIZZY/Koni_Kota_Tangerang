@extends('layouts.frontend')

@section('title', $event->nama . ' - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
        <span class="inline-block px-4 py-2 rounded-full text-white text-sm font-medium mb-4
            @if($event->status == 'upcoming') bg-green-500
            @elseif($event->status == 'ongoing') bg-yellow-500
            @else bg-gray-500
            @endif">
            {{ $event->status == 'upcoming' ? '📅 Akan Datang' : ($event->status == 'ongoing' ? '🔴 Berlangsung' : '✅ Selesai') }}
        </span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4">{{ $event->nama }}</h1>
        <div class="flex flex-wrap items-center gap-4 text-white/80">
            <span>📅 {{ $event->tanggal_mulai->format('d F Y, H:i') }} WIB</span>
            @if($event->lokasi)
            <span>📍 {{ $event->lokasi }}</span>
            @endif
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($event->gambar)
        <div class="mb-10 -mt-20 relative z-10" data-aos="fade-up">
            <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->nama }}" class="w-full rounded-2xl shadow-2xl">
        </div>
        @endif
        
        <div class="bg-gray-50 rounded-2xl p-6 mb-8" data-aos="fade-up">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                <div class="text-center">
                    <p class="text-gray-500 text-sm mb-1">Tanggal Mulai</p>
                    <p class="font-bold text-gray-900">{{ $event->tanggal_mulai->format('d M Y') }}</p>
                    <p class="text-primary-600">{{ $event->tanggal_mulai->format('H:i') }} WIB</p>
                </div>
                @if($event->tanggal_selesai)
                <div class="text-center">
                    <p class="text-gray-500 text-sm mb-1">Tanggal Selesai</p>
                    <p class="font-bold text-gray-900">{{ $event->tanggal_selesai->format('d M Y') }}</p>
                    <p class="text-primary-600">{{ $event->tanggal_selesai->format('H:i') }} WIB</p>
                </div>
                @endif
                <div class="text-center">
                    <p class="text-gray-500 text-sm mb-1">Lokasi</p>
                    <p class="font-bold text-gray-900">{{ $event->lokasi ?? 'TBA' }}</p>
                </div>
            </div>
        </div>
        
        @if($event->deskripsi)
        <div class="mb-8" data-aos="fade-up">
            <p class="text-lg text-gray-600 leading-relaxed">{{ $event->deskripsi }}</p>
        </div>
        @endif
        
        @if($event->konten)
        <article class="prose prose-lg max-w-none" data-aos="fade-up">
            {!! $event->konten !!}
        </article>
        @endif
        
        <div class="mt-12 pt-8 border-t border-gray-200" data-aos="fade-up">
            <a href="{{ route('event') }}" class="inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                </svg>
                Kembali ke Daftar Event
            </a>
        </div>
    </div>
</section>
@endsection

