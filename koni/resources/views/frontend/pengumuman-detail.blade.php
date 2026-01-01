@extends('layouts.frontend')

@section('title', $pengumuman->judul . ' - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
        @if($pengumuman->is_important)
        <span class="inline-block px-4 py-2 bg-red-500 rounded-full text-white text-sm font-medium mb-4">
            🔔 PENTING
        </span>
        @endif
        <h1 class="text-3xl md:text-4xl font-bold text-white mb-4">{{ $pengumuman->judul }}</h1>
        <p class="text-white/80">📅 {{ $pengumuman->created_at->format('d F Y') }}</p>
    </div>
</section>

<!-- Content Section -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <article class="prose prose-lg max-w-none" data-aos="fade-up">
            {!! nl2br(e($pengumuman->konten)) !!}
        </article>
        
        @if($pengumuman->file)
        <div class="mt-8 p-6 bg-gradient-to-r from-red-50 to-red-100 rounded-2xl border border-red-200" data-aos="fade-up">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 bg-red-500 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zM6 20V4h7v5h5v11H6z"/>
                            <path d="M8 12h8v2H8zm0 3h8v2H8z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">File Lampiran PDF</h3>
                        <p class="text-gray-600 text-sm">{{ $pengumuman->file_name ?? 'Dokumen.pdf' }}</p>
                    </div>
                </div>
                <a href="{{ asset('storage/' . $pengumuman->file) }}" download="{{ $pengumuman->file_name ?? 'pengumuman.pdf' }}" class="inline-flex items-center px-6 py-3 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700 transition shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Download PDF
                </a>
            </div>
        </div>
        @endif
        
        <div class="mt-12 pt-8 border-t border-gray-200" data-aos="fade-up">
            <a href="{{ route('pengumuman') }}" class="inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                </svg>
                Kembali ke Daftar Pengumuman
            </a>
        </div>
    </div>
</section>
@endsection

