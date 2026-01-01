@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page-title', 'Kelola Berita')

@section('content')
<div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
    <div class="p-4 sm:p-6 border-b flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-4">
        <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Daftar Berita</h3>
        <a href="{{ route('admin.berita.create') }}" class="w-full sm:w-auto px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition flex items-center justify-center sm:justify-start space-x-2 text-sm sm:text-base">
            <span>+</span>
            <span>Tambah Berita</span>
        </a>
    </div>
    
    <!-- Mobile Card View -->
    <div class="lg:hidden p-4 sm:p-6 space-y-4">
        @forelse($beritas as $berita)
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
            <div class="flex items-start space-x-3 mb-3">
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                    @if($berita->gambar)
                    <img src="{{ asset('storage/' . $berita->gambar) }}" alt="" class="w-full h-full object-cover">
                    @else
                    <span class="text-lg">📰</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm mb-1 line-clamp-2">{{ $berita->judul }}</p>
                    <p class="text-xs text-gray-500 line-clamp-1">{{ Str::limit($berita->ringkasan, 40) }}</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 mb-3">
                <span class="px-2 py-1 bg-primary-100 text-primary-700 text-xs font-medium rounded capitalize">{{ $berita->kategori }}</span>
                <span class="px-2 py-1 bg-{{ $berita->is_published ? 'green' : 'gray' }}-100 text-{{ $berita->is_published ? 'green' : 'gray' }}-700 text-xs font-medium rounded">
                    {{ $berita->is_published ? 'Published' : 'Draft' }}
                </span>
                <span class="text-xs text-gray-500">{{ $berita->tanggal_publikasi->format('d M Y') }}</span>
            </div>
            <div class="flex items-center justify-end space-x-2 pt-3 border-t">
                <a href="{{ route('berita.detail', $berita->slug) }}" target="_blank" class="p-2 text-gray-500 hover:text-primary-600 transition">
                    👁️
                </a>
                <a href="{{ route('admin.berita.edit', $berita) }}" class="p-2 text-gray-500 hover:text-primary-600 transition">
                    ✏️
                </a>
                <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-gray-500 hover:text-red-600 transition">
                        🗑️
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-12 text-center">
            <span class="text-4xl mb-2 block">📰</span>
            <p class="text-gray-500 mb-2">Belum ada berita.</p>
            <a href="{{ route('admin.berita.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
        </div>
        @endforelse
    </div>
    
    <!-- Desktop Table View -->
    <div class="hidden lg:block overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Berita</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 xl:px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($beritas as $berita)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 xl:px-6 py-4">
                        <div class="flex items-center space-x-3 xl:space-x-4">
                            <div class="w-10 h-10 xl:w-12 xl:h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($berita->gambar)
                                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="" class="w-full h-full object-cover">
                                @else
                                <span class="text-lg xl:text-xl">📰</span>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900 text-sm xl:text-base truncate">{{ Str::limit($berita->judul, 50) }}</p>
                                <p class="text-xs xl:text-sm text-gray-500 truncate">{{ Str::limit($berita->ringkasan, 60) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 xl:px-6 py-4">
                        <span class="px-2 py-1 bg-primary-100 text-primary-700 text-xs font-medium rounded capitalize">{{ $berita->kategori }}</span>
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-xs xl:text-sm text-gray-500">
                        {{ $berita->tanggal_publikasi->format('d M Y') }}
                    </td>
                    <td class="px-4 xl:px-6 py-4">
                        <span class="px-2 py-1 bg-{{ $berita->is_published ? 'green' : 'gray' }}-100 text-{{ $berita->is_published ? 'green' : 'gray' }}-700 text-xs font-medium rounded">
                            {{ $berita->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-1 xl:space-x-2">
                            <a href="{{ route('berita.detail', $berita->slug) }}" target="_blank" class="p-1.5 xl:p-2 text-gray-500 hover:text-primary-600 transition" title="Lihat">
                                👁️
                            </a>
                            <a href="{{ route('admin.berita.edit', $berita) }}" class="p-1.5 xl:p-2 text-gray-500 hover:text-primary-600 transition" title="Edit">
                                ✏️
                            </a>
                            <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 xl:p-2 text-gray-500 hover:text-red-600 transition" title="Hapus">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <span class="text-4xl mb-2 block">📰</span>
                        Belum ada berita. <a href="{{ route('admin.berita.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($beritas->hasPages())
    <div class="p-4 sm:p-6 border-t">
        {{ $beritas->links() }}
    </div>
    @endif
</div>
@endsection

