@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page-title', 'Kelola Galeri')

@section('content')
<div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
    <div class="p-4 sm:p-6 border-b flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-4">
        <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Daftar Foto</h3>
        <a href="{{ route('admin.galeri.create') }}" class="w-full sm:w-auto px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition flex items-center justify-center sm:justify-start space-x-2 text-sm sm:text-base">
            <span>+</span>
            <span>Tambah Foto</span>
        </a>
    </div>
    
    <div class="p-4 sm:p-6">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4 lg:gap-6">
            @forelse($galeris as $galeri)
            <div class="group relative rounded-lg sm:rounded-xl overflow-hidden shadow-md">
                <div class="aspect-square">
                    <img src="{{ $galeri->gambar_url }}" alt="{{ $galeri->judul }}" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-between p-2 sm:p-4">
                    <div>
                        <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 bg-primary-600 text-white text-xs rounded capitalize">{{ $galeri->kategori }}</span>
                        <h4 class="text-white font-medium mt-1 sm:mt-2 line-clamp-2 text-xs sm:text-sm">{{ $galeri->judul }}</h4>
                    </div>
                    <div class="flex justify-end space-x-1 sm:space-x-2">
                        <a href="{{ route('admin.galeri.edit', $galeri) }}" class="w-7 h-7 sm:w-8 sm:h-8 bg-white rounded-full flex items-center justify-center text-gray-700 hover:bg-gray-100 text-xs sm:text-sm">
                            ✏️
                        </a>
                        <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-7 h-7 sm:w-8 sm:h-8 bg-white rounded-full flex items-center justify-center text-red-600 hover:bg-gray-100 text-xs sm:text-sm">
                                🗑️
                            </button>
                        </form>
                    </div>
                </div>
                @if(!$galeri->is_active)
                <div class="absolute top-1.5 sm:top-2 right-1.5 sm:right-2">
                    <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 bg-gray-500 text-white text-xs rounded">Nonaktif</span>
                </div>
                @endif
            </div>
            @empty
            <div class="col-span-2 sm:col-span-3 lg:col-span-4 xl:col-span-5 text-center py-12">
                <span class="text-4xl mb-2 block">📷</span>
                <p class="text-gray-500 text-sm sm:text-base">Belum ada foto. <a href="{{ route('admin.galeri.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a></p>
            </div>
            @endforelse
        </div>
    </div>
    
    @if($galeris->hasPages())
    <div class="p-4 sm:p-6 border-t">
        {{ $galeris->links() }}
    </div>
    @endif
</div>
@endsection

