@extends('layouts.frontend')

@section('title', 'Galeri - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Galeri</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Dokumentasi kegiatan dan momen berharga KONI Kota Tangerang</p>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
            @forelse($galeris as $galeri)
            <div class="card-hover group relative overflow-hidden rounded-2xl shadow-lg cursor-pointer" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}" onclick="openLightbox('{{ $galeri->gambar_url }}', '{{ $galeri->judul }}')">
                <div class="aspect-square">
                    <img src="{{ $galeri->gambar_url }}" alt="{{ $galeri->judul }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <span class="inline-block px-2 py-1 bg-primary-600 text-white text-xs rounded mb-2 capitalize">{{ $galeri->kategori }}</span>
                        <h3 class="text-white font-semibold">{{ $galeri->judul }}</h3>
                        @if($galeri->deskripsi)
                        <p class="text-white/80 text-sm line-clamp-2">{{ $galeri->deskripsi }}</p>
                        @endif
                    </div>
                </div>
                <div class="absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-lg rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                    </svg>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center py-16">
                <span class="text-6xl mb-4 block">📷</span>
                <p class="text-gray-500 text-lg">Belum ada foto di galeri</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $galeris->links() }}
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center">
    <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white text-4xl hover:text-gray-300 transition">&times;</button>
    <img id="lightbox-img" src="" alt="" class="max-w-[90vw] max-h-[90vh] rounded-lg shadow-2xl">
    <p id="lightbox-title" class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white text-lg font-semibold"></p>
</div>

@push('scripts')
<script>
function openLightbox(src, title) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-title').textContent = title;
    document.getElementById('lightbox').classList.remove('hidden');
    document.getElementById('lightbox').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.getElementById('lightbox').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) closeLightbox();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>
@endpush
@endsection

