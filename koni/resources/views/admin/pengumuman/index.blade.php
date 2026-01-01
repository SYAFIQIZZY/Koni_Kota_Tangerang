@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('page-title', 'Kelola Pengumuman')

@section('content')
<div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
    <div class="p-4 sm:p-6 border-b flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-4">
        <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Daftar Pengumuman</h3>
        <a href="{{ route('admin.pengumuman.create') }}" class="w-full sm:w-auto px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition flex items-center justify-center sm:justify-start space-x-2 text-sm sm:text-base">
            <span>+</span>
            <span>Tambah Pengumuman</span>
        </a>
    </div>
    
    <!-- Mobile Card View -->
    <div class="lg:hidden p-4 sm:p-6 space-y-4">
        @forelse($pengumumen as $pengumuman)
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
            <div class="flex items-start space-x-3 mb-3">
                <div class="w-12 h-12 bg-{{ $pengumuman->is_important ? 'red' : 'yellow' }}-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="text-lg">{{ $pengumuman->is_important ? '🔔' : '📢' }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm mb-1 line-clamp-2">{{ $pengumuman->judul }}</p>
                    <div class="flex flex-wrap gap-1.5 mt-1">
                        @if($pengumuman->is_important)
                        <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs rounded">Penting</span>
                        @endif
                        @if($pengumuman->file)
                        <a href="{{ asset('storage/' . $pengumuman->file) }}" target="_blank" class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded flex items-center hover:bg-blue-200">
                            📄 PDF
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-between pt-3 border-t">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-1 bg-{{ $pengumuman->is_active ? 'green' : 'gray' }}-100 text-{{ $pengumuman->is_active ? 'green' : 'gray' }}-700 text-xs font-medium rounded">
                        {{ $pengumuman->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    <span class="text-xs text-gray-500">{{ $pengumuman->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('pengumuman.detail', $pengumuman->slug) }}" target="_blank" class="p-2 text-gray-500 hover:text-primary-600 transition">
                        👁️
                    </a>
                    <a href="{{ route('admin.pengumuman.edit', $pengumuman) }}" class="p-2 text-gray-500 hover:text-primary-600 transition">
                        ✏️
                    </a>
                    <form action="{{ route('admin.pengumuman.destroy', $pengumuman) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-gray-500 hover:text-red-600 transition">
                            🗑️
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-12 text-center">
            <span class="text-4xl mb-2 block">📢</span>
            <p class="text-gray-500 mb-2">Belum ada pengumuman.</p>
            <a href="{{ route('admin.pengumuman.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
        </div>
        @endforelse
    </div>
    
    <!-- Desktop Table View -->
    <div class="hidden lg:block overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengumuman</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 xl:px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pengumumen as $pengumuman)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 xl:px-6 py-4">
                        <div class="flex items-center space-x-3 xl:space-x-4">
                            <div class="w-10 h-10 xl:w-12 xl:h-12 bg-{{ $pengumuman->is_important ? 'red' : 'yellow' }}-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-lg xl:text-xl">{{ $pengumuman->is_important ? '🔔' : '📢' }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900 text-sm xl:text-base truncate">{{ Str::limit($pengumuman->judul, 50) }}</p>
                                <div class="flex items-center space-x-2 mt-1">
                                    @if($pengumuman->is_important)
                                    <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs rounded">Penting</span>
                                    @endif
                                    @if($pengumuman->file)
                                    <a href="{{ asset('storage/' . $pengumuman->file) }}" target="_blank" class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded flex items-center hover:bg-blue-200">
                                        📄 PDF
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-xs xl:text-sm text-gray-500">
                        {{ $pengumuman->created_at->format('d M Y') }}
                    </td>
                    <td class="px-4 xl:px-6 py-4">
                        <span class="px-2 py-1 bg-{{ $pengumuman->is_active ? 'green' : 'gray' }}-100 text-{{ $pengumuman->is_active ? 'green' : 'gray' }}-700 text-xs font-medium rounded">
                            {{ $pengumuman->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-1 xl:space-x-2">
                            <a href="{{ route('pengumuman.detail', $pengumuman->slug) }}" target="_blank" class="p-1.5 xl:p-2 text-gray-500 hover:text-primary-600 transition">
                                👁️
                            </a>
                            <a href="{{ route('admin.pengumuman.edit', $pengumuman) }}" class="p-1.5 xl:p-2 text-gray-500 hover:text-primary-600 transition">
                                ✏️
                            </a>
                            <form action="{{ route('admin.pengumuman.destroy', $pengumuman) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 xl:p-2 text-gray-500 hover:text-red-600 transition">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <span class="text-4xl mb-2 block">📢</span>
                        Belum ada pengumuman. <a href="{{ route('admin.pengumuman.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($pengumumen->hasPages())
    <div class="p-4 sm:p-6 border-t">
        {{ $pengumumen->links() }}
    </div>
    @endif
</div>
@endsection

