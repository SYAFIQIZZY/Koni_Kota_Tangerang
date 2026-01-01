@extends('layouts.admin')

@section('title', 'Kelola Cabang Olahraga')
@section('page-title', 'Kelola Cabang Olahraga')

@section('content')
<div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
    <div class="p-4 sm:p-6 border-b">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-4">
            <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Daftar Cabang Olahraga</h3>
            <a href="{{ route('admin.cabor.create') }}" class="w-full sm:w-auto px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition flex items-center justify-center sm:justify-start space-x-2 text-sm sm:text-base">
                <span>+</span>
                <span>Tambah Cabor</span>
            </a>
        </div>
        
        <!-- Search Form -->
        <form method="GET" action="{{ route('admin.cabor.index') }}" class="mt-3 sm:mt-4">
            <div class="relative">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari berdasarkan nama, singkatan, kategori, atau ketua..." 
                    class="w-full pl-9 sm:pl-10 pr-8 sm:pr-10 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                >
                <div class="absolute inset-y-0 left-0 pl-2.5 sm:pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 sm:h-5 sm:w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                @if(request('search'))
                <a href="{{ route('admin.cabor.index') }}" class="absolute inset-y-0 right-0 pr-2.5 sm:pr-3 flex items-center">
                    <svg class="h-4 w-4 sm:h-5 sm:w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
                @endif
            </div>
        </form>
    </div>
    
    <!-- Mobile Card View -->
    <div class="lg:hidden space-y-4">
        @forelse($cabors as $cabor)
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center space-x-3 flex-1 min-w-0">
                    <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-xl">{{ $cabor->icon ?? '⚽' }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-900 truncate">{{ $cabor->nama }}</p>
                        <div class="flex flex-wrap gap-1 mt-1">
                            @if($cabor->singkatan)
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded">{{ $cabor->singkatan }}</span>
                            @endif
                            @if($cabor->is_unggulan)
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded">⭐ Unggulan</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 mb-3">
                @php
                    $kategoriLabels = [
                        'permainan' => ['label' => 'Permainan', 'color' => 'blue'],
                        'terukur' => ['label' => 'Terukur', 'color' => 'green'],
                        'beladiri' => ['label' => 'Beladiri', 'color' => 'red'],
                        'konsentrasi' => ['label' => 'Konsentrasi', 'color' => 'purple'],
                        'fungsional' => ['label' => 'Fungsional', 'color' => 'gray'],
                    ];
                    $kategoriInfo = $kategoriLabels[$cabor->kategori] ?? ['label' => 'Lainnya', 'color' => 'gray'];
                @endphp
                <span class="px-2 py-1 bg-{{ $kategoriInfo['color'] }}-100 text-{{ $kategoriInfo['color'] }}-700 text-xs font-medium rounded">
                    {{ $kategoriInfo['label'] }}
                </span>
                <span class="px-2 py-1 bg-{{ $cabor->is_active ? 'green' : 'gray' }}-100 text-{{ $cabor->is_active ? 'green' : 'gray' }}-700 text-xs font-medium rounded">
                    {{ $cabor->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <div class="flex items-center justify-end space-x-2 pt-3 border-t">
                <a href="{{ route('cabor.detail', $cabor->slug) }}" target="_blank" class="p-2 text-gray-500 hover:text-primary-600 transition">
                    👁️
                </a>
                <a href="{{ route('admin.cabor.edit', $cabor) }}" class="p-2 text-gray-500 hover:text-primary-600 transition">
                    ✏️
                </a>
                <form action="{{ route('admin.cabor.destroy', $cabor) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus cabor ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-gray-500 hover:text-red-600 transition">
                        🗑️
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
            <span class="text-4xl mb-2 block">⚽</span>
            @if(request('search'))
                <p class="text-gray-500 mb-2">Tidak ada hasil untuk "{{ request('search') }}".</p>
                <a href="{{ route('admin.cabor.index') }}" class="text-primary-600 hover:underline">Hapus filter</a>
            @else
                <p class="text-gray-500 mb-2">Belum ada cabang olahraga.</p>
                <a href="{{ route('admin.cabor.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
            @endif
        </div>
        @endforelse
    </div>
    
    <!-- Desktop Table View -->
    <div class="hidden lg:block overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Cabor</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 xl:px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($cabors as $cabor)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 xl:px-6 py-4">
                        <div class="flex items-center space-x-3 xl:space-x-4">
                            <div class="w-10 h-10 xl:w-12 xl:h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-xl xl:text-2xl">{{ $cabor->icon ?? '⚽' }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900 truncate text-sm xl:text-base">{{ $cabor->nama }}</p>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    @if($cabor->singkatan)
                                    <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded">{{ $cabor->singkatan }}</span>
                                    @endif
                                    @if($cabor->is_unggulan)
                                    <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded">⭐ Unggulan</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 xl:px-6 py-4">
                        @php
                            $kategoriLabels = [
                                'permainan' => ['label' => 'Permainan', 'color' => 'blue'],
                                'terukur' => ['label' => 'Terukur', 'color' => 'green'],
                                'beladiri' => ['label' => 'Beladiri', 'color' => 'red'],
                                'konsentrasi' => ['label' => 'Konsentrasi', 'color' => 'purple'],
                                'fungsional' => ['label' => 'Fungsional', 'color' => 'gray'],
                            ];
                            $kategoriInfo = $kategoriLabels[$cabor->kategori] ?? ['label' => 'Lainnya', 'color' => 'gray'];
                        @endphp
                        <span class="px-2 py-1 bg-{{ $kategoriInfo['color'] }}-100 text-{{ $kategoriInfo['color'] }}-700 text-xs font-medium rounded">
                            {{ $kategoriInfo['label'] }}
                        </span>
                    </td>
                    <td class="px-4 xl:px-6 py-4">
                        <span class="px-2 py-1 bg-{{ $cabor->is_active ? 'green' : 'gray' }}-100 text-{{ $cabor->is_active ? 'green' : 'gray' }}-700 text-xs font-medium rounded">
                            {{ $cabor->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-1 xl:space-x-2">
                            <a href="{{ route('cabor.detail', $cabor->slug) }}" target="_blank" class="p-1.5 xl:p-2 text-gray-500 hover:text-primary-600 transition">
                                👁️
                            </a>
                            <a href="{{ route('admin.cabor.edit', $cabor) }}" class="p-1.5 xl:p-2 text-gray-500 hover:text-primary-600 transition">
                                ✏️
                            </a>
                            <form action="{{ route('admin.cabor.destroy', $cabor) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus cabor ini?')">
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
                        <span class="text-4xl mb-2 block">⚽</span>
                        @if(request('search'))
                            Tidak ada hasil untuk "{{ request('search') }}". 
                            <a href="{{ route('admin.cabor.index') }}" class="text-primary-600 hover:underline">Hapus filter</a>
                        @else
                            Belum ada cabang olahraga. <a href="{{ route('admin.cabor.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($cabors->hasPages())
    <div class="p-4 sm:p-6 border-t">
        {{ $cabors->links() }}
    </div>
    @endif
</div>
@endsection

