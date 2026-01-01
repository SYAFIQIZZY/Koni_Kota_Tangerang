@extends('layouts.frontend')

@section('title', 'Event - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Event</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Jadwal kegiatan dan kompetisi olahraga KONI Kota Tangerang</p>
    </div>
</section>

<!-- Event List Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @forelse($events as $event)
            <article class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="aspect-video bg-gray-200 relative overflow-hidden">
                    @if($event->gambar)
                    <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->nama }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-400 to-primary-600">
                        <span class="text-6xl">🏆</span>
                    </div>
                    @endif
                    <span class="absolute top-4 left-4 px-3 py-1 text-white text-xs font-semibold rounded-full uppercase
                        @if($event->status == 'upcoming') bg-green-500
                        @elseif($event->status == 'ongoing') bg-accent-500
                        @else bg-gray-500
                        @endif">
                        {{ $event->status == 'upcoming' ? 'Akan Datang' : ($event->status == 'ongoing' ? 'Berlangsung' : 'Selesai') }}
                    </span>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-14 h-14 bg-primary-100 rounded-xl flex flex-col items-center justify-center">
                            <span class="text-xl font-bold text-primary-600">{{ $event->tanggal_mulai->format('d') }}</span>
                            <span class="text-xs text-primary-600 uppercase">{{ $event->tanggal_mulai->format('M') }}</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 line-clamp-1">{{ $event->nama }}</h3>
                            @if($event->lokasi)
                            <p class="text-gray-500 text-sm flex items-center">
                                <span class="mr-1">📍</span> {{ $event->lokasi }}
                            </p>
                            @endif
                        </div>
                    </div>
                    @if($event->deskripsi)
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $event->deskripsi }}</p>
                    @endif
                    <a href="{{ route('event.detail', $event->slug) }}" class="inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition">
                        Lihat Detail
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-3 text-center py-16">
                <span class="text-6xl mb-4 block">🏆</span>
                <p class="text-gray-500 text-lg">Belum ada event tersedia</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $events->links() }}
        </div>
    </div>
</section>
@endsection

