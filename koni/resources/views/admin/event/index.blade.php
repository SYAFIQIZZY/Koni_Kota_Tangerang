@extends('layouts.admin')

@section('title', 'Kelola Event')
@section('page-title', 'Kelola Event')

@section('content')
<div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
    <div class="p-4 sm:p-6 border-b flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-4">
        <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Daftar Event</h3>
        <a href="{{ route('admin.event.create') }}" class="w-full sm:w-auto px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition flex items-center justify-center sm:justify-start space-x-2 text-sm sm:text-base">
            <span>+</span>
            <span>Tambah Event</span>
        </a>
    </div>
    
    <!-- Mobile Card View -->
    <div class="lg:hidden p-4 sm:p-6 space-y-4">
        @forelse($events as $event)
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
            <div class="flex items-start space-x-3 mb-3">
                <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                    @if($event->gambar)
                    <img src="{{ asset('storage/' . $event->gambar) }}" alt="" class="w-full h-full object-cover">
                    @else
                    <span class="text-lg">🏆</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm mb-1 line-clamp-2">{{ $event->nama }}</p>
                    <p class="text-xs text-gray-500 line-clamp-1">{{ Str::limit($event->deskripsi, 40) }}</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 mb-3">
                <span class="text-xs text-gray-500">{{ $event->tanggal_mulai->format('d M Y') }}</span>
                @if($event->lokasi)
                <span class="text-xs text-gray-500">📍 {{ Str::limit($event->lokasi, 20) }}</span>
                @endif
                <span class="px-2 py-1 text-xs font-medium rounded
                    @if($event->status == 'upcoming') bg-green-100 text-green-700
                    @elseif($event->status == 'ongoing') bg-yellow-100 text-yellow-700
                    @else bg-gray-100 text-gray-700
                    @endif">
                    {{ $event->status == 'upcoming' ? 'Akan Datang' : ($event->status == 'ongoing' ? 'Berlangsung' : 'Selesai') }}
                </span>
            </div>
            <div class="flex items-center justify-end space-x-2 pt-3 border-t">
                <a href="{{ route('event.detail', $event->slug) }}" target="_blank" class="p-2 text-gray-500 hover:text-primary-600 transition">
                    👁️
                </a>
                <a href="{{ route('admin.event.edit', $event) }}" class="p-2 text-gray-500 hover:text-primary-600 transition">
                    ✏️
                </a>
                <form action="{{ route('admin.event.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus event ini?')">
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
            <span class="text-4xl mb-2 block">🏆</span>
            <p class="text-gray-500 mb-2">Belum ada event.</p>
            <a href="{{ route('admin.event.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
        </div>
        @endforelse
    </div>
    
    <!-- Desktop Table View -->
    <div class="hidden lg:block overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Event</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider hidden xl:table-cell">Lokasi</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 xl:px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($events as $event)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 xl:px-6 py-4">
                        <div class="flex items-center space-x-3 xl:space-x-4">
                            <div class="w-10 h-10 xl:w-12 xl:h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($event->gambar)
                                <img src="{{ asset('storage/' . $event->gambar) }}" alt="" class="w-full h-full object-cover">
                                @else
                                <span class="text-lg xl:text-xl">🏆</span>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900 text-sm xl:text-base truncate">{{ Str::limit($event->nama, 40) }}</p>
                                <p class="text-xs xl:text-sm text-gray-500 truncate">{{ Str::limit($event->deskripsi, 50) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-xs xl:text-sm text-gray-500">
                        {{ $event->tanggal_mulai->format('d M Y') }}
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-xs xl:text-sm text-gray-500 hidden xl:table-cell">
                        {{ $event->lokasi ?? '-' }}
                    </td>
                    <td class="px-4 xl:px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded
                            @if($event->status == 'upcoming') bg-green-100 text-green-700
                            @elseif($event->status == 'ongoing') bg-yellow-100 text-yellow-700
                            @else bg-gray-100 text-gray-700
                            @endif">
                            {{ $event->status == 'upcoming' ? 'Akan Datang' : ($event->status == 'ongoing' ? 'Berlangsung' : 'Selesai') }}
                        </span>
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-1 xl:space-x-2">
                            <a href="{{ route('event.detail', $event->slug) }}" target="_blank" class="p-1.5 xl:p-2 text-gray-500 hover:text-primary-600 transition">
                                👁️
                            </a>
                            <a href="{{ route('admin.event.edit', $event) }}" class="p-1.5 xl:p-2 text-gray-500 hover:text-primary-600 transition">
                                ✏️
                            </a>
                            <form action="{{ route('admin.event.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus event ini?')">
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
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <span class="text-4xl mb-2 block">🏆</span>
                        Belum ada event. <a href="{{ route('admin.event.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($events->hasPages())
    <div class="p-4 sm:p-6 border-t">
        {{ $events->links() }}
    </div>
    @endif
</div>
@endsection

