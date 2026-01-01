@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 sm:gap-6 mb-6 sm:mb-8">
    <div class="admin-card bg-white rounded-lg sm:rounded-xl p-4 sm:p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs sm:text-sm">Total Berita</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['berita'] }}</p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <span class="text-xl sm:text-2xl">📰</span>
            </div>
        </div>
    </div>
    
    <div class="admin-card bg-white rounded-xl p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Galeri</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['galeri'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <span class="text-2xl">📷</span>
            </div>
        </div>
    </div>
    
    <div class="admin-card bg-white rounded-xl p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pengumuman</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['pengumuman'] }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <span class="text-2xl">📢</span>
            </div>
        </div>
    </div>
    
    <div class="admin-card bg-white rounded-xl p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Event</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['event'] }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <span class="text-2xl">🏆</span>
            </div>
        </div>
    </div>
    
    <div class="admin-card bg-white rounded-xl p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Cabor</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['cabor'] }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                <span class="text-2xl">⚽</span>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 sm:gap-8">
    <!-- Recent Berita -->
    <div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
        <div class="p-4 sm:p-6 border-b flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <h3 class="font-semibold text-gray-900 text-sm sm:text-base">Berita Terbaru</h3>
            <a href="{{ route('admin.berita.index') }}" class="text-primary-600 text-xs sm:text-sm font-medium hover:underline">Lihat Semua</a>
        </div>
        <div class="p-4 sm:p-6">
            @forelse($recentBerita as $berita)
            <div class="flex items-center space-x-3 sm:space-x-4 {{ !$loop->last ? 'mb-3 sm:mb-4 pb-3 sm:pb-4 border-b' : '' }}">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                    @if($berita->gambar)
                    <img src="{{ asset('storage/' . $berita->gambar) }}" alt="" class="w-full h-full object-cover">
                    @else
                    <span class="text-lg sm:text-xl">📰</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 truncate text-sm sm:text-base">{{ $berita->judul }}</p>
                    <p class="text-xs sm:text-sm text-gray-500">{{ $berita->tanggal_publikasi->format('d M Y') }}</p>
                </div>
                <span class="px-2 py-1 bg-{{ $berita->is_published ? 'green' : 'gray' }}-100 text-{{ $berita->is_published ? 'green' : 'gray' }}-700 text-xs rounded flex-shrink-0">
                    {{ $berita->is_published ? 'Published' : 'Draft' }}
                </span>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4 text-sm sm:text-base">Belum ada berita</p>
            @endforelse
        </div>
    </div>
    
    <!-- Recent Pengumuman -->
    <div class="bg-white rounded-lg sm:rounded-xl shadow-sm">
        <div class="p-4 sm:p-6 border-b flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <h3 class="font-semibold text-gray-900 text-sm sm:text-base">Pengumuman Terbaru</h3>
            <a href="{{ route('admin.pengumuman.index') }}" class="text-primary-600 text-xs sm:text-sm font-medium hover:underline">Lihat Semua</a>
        </div>
        <div class="p-4 sm:p-6">
            @forelse($recentPengumuman as $pengumuman)
            <div class="flex items-center space-x-3 sm:space-x-4 {{ !$loop->last ? 'mb-3 sm:mb-4 pb-3 sm:pb-4 border-b' : '' }}">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-{{ $pengumuman->is_important ? 'red' : 'yellow' }}-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="text-lg sm:text-xl">{{ $pengumuman->is_important ? '🔔' : '📢' }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 truncate text-sm sm:text-base">{{ $pengumuman->judul }}</p>
                    <p class="text-xs sm:text-sm text-gray-500">{{ $pengumuman->created_at->format('d M Y') }}</p>
                </div>
                @if($pengumuman->is_important)
                <span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded flex-shrink-0">Penting</span>
                @endif
            </div>
            @empty
            <p class="text-gray-500 text-center py-4 text-sm sm:text-base">Belum ada pengumuman</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-6 sm:mt-8 bg-white rounded-lg sm:rounded-xl shadow-sm p-4 sm:p-6">
    <h3 class="font-semibold text-gray-900 mb-3 sm:mb-4 text-sm sm:text-base">Aksi Cepat</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        <a href="{{ route('admin.berita.create') }}" class="flex flex-col items-center p-3 sm:p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
            <span class="text-2xl sm:text-3xl mb-1 sm:mb-2">📰</span>
            <span class="text-xs sm:text-sm font-medium text-gray-700 text-center">Tambah Berita</span>
        </a>
        <a href="{{ route('admin.galeri.create') }}" class="flex flex-col items-center p-3 sm:p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
            <span class="text-2xl sm:text-3xl mb-1 sm:mb-2">📷</span>
            <span class="text-xs sm:text-sm font-medium text-gray-700 text-center">Tambah Foto</span>
        </a>
        <a href="{{ route('admin.pengumuman.create') }}" class="flex flex-col items-center p-3 sm:p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition">
            <span class="text-2xl sm:text-3xl mb-1 sm:mb-2">📢</span>
            <span class="text-xs sm:text-sm font-medium text-gray-700 text-center">Buat Pengumuman</span>
        </a>
        <a href="{{ route('admin.event.create') }}" class="flex flex-col items-center p-3 sm:p-4 bg-green-50 rounded-lg hover:bg-green-100 transition">
            <span class="text-2xl sm:text-3xl mb-1 sm:mb-2">🏆</span>
            <span class="text-xs sm:text-sm font-medium text-gray-700 text-center">Tambah Event</span>
        </a>
        <a href="{{ route('admin.cabor.create') }}" class="flex flex-col items-center p-3 sm:p-4 bg-red-50 rounded-lg hover:bg-red-100 transition">
            <span class="text-2xl sm:text-3xl mb-1 sm:mb-2">⚽</span>
            <span class="text-xs sm:text-sm font-medium text-gray-700 text-center">Tambah Cabor</span>
        </a>
    </div>
</div>
@endsection

