@extends('layouts.admin')

@section('title', 'Kelola User')
@section('page-title', 'Kelola User')

@section('content')
<div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
    <div class="p-4 sm:p-6 border-b flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-4">
        <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Daftar User</h3>
        <a href="{{ route('admin.user.create') }}" class="w-full sm:w-auto px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition flex items-center justify-center sm:justify-start space-x-2 text-sm sm:text-base">
            <span>+</span>
            <span>Tambah User</span>
        </a>
    </div>
    
    @if(session('success'))
    <div class="mx-4 sm:mx-6 mt-4 bg-green-50 border border-green-200 text-green-700 px-3 sm:px-4 py-2 sm:py-3 rounded-lg text-xs sm:text-sm">
        {{ session('success') }}
    </div>
    @endif
    
    @if(session('error'))
    <div class="mx-4 sm:mx-6 mt-4 bg-red-50 border border-red-200 text-red-700 px-3 sm:px-4 py-2 sm:py-3 rounded-lg text-xs sm:text-sm">
        {{ session('error') }}
    </div>
    @endif
    
    <!-- Mobile Card View -->
    <div class="lg:hidden p-4 sm:p-6 space-y-4">
        @forelse($users as $user)
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
            <div class="flex items-start space-x-3 mb-3">
                <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-primary-600 font-semibold text-base">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm mb-1">{{ $user->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                    @if($user->id === auth()->id())
                    <span class="text-xs text-gray-500">(Anda)</span>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap gap-2 mb-3">
                @if($user->role === 'admin')
                <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-medium rounded">Admin</span>
                @else
                <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded">User</span>
                @endif
                <span class="text-xs text-gray-500">{{ $user->created_at->format('d M Y') }}</span>
            </div>
            <div class="flex items-center justify-end space-x-2 pt-3 border-t">
                <a href="{{ route('admin.user.edit', $user) }}" class="p-2 text-gray-500 hover:text-primary-600 transition">
                    ✏️
                </a>
                @if($user->id !== auth()->id())
                <form action="{{ route('admin.user.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-gray-500 hover:text-red-600 transition">
                        🗑️
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-12 text-center">
            <span class="text-4xl mb-2 block">👥</span>
            <p class="text-gray-500 mb-2">Belum ada user.</p>
            <a href="{{ route('admin.user.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
        </div>
        @endforelse
    </div>
    
    <!-- Desktop Table View -->
    <div class="hidden lg:block overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-4 xl:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider hidden xl:table-cell">Terdaftar</th>
                    <th class="px-4 xl:px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 xl:px-6 py-4">
                        <div class="flex items-center space-x-3 xl:space-x-4">
                            <div class="w-10 h-10 xl:w-12 xl:h-12 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-primary-600 font-semibold text-base xl:text-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900 text-sm xl:text-base truncate">{{ $user->name }}</p>
                                @if($user->id === auth()->id())
                                <span class="text-xs text-gray-500">(Anda)</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-4 xl:px-6 py-4">
                        <p class="text-xs xl:text-sm text-gray-700 truncate">{{ $user->email }}</p>
                    </td>
                    <td class="px-4 xl:px-6 py-4">
                        @if($user->role === 'admin')
                        <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-medium rounded">Admin</span>
                        @else
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded">User</span>
                        @endif
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-xs xl:text-sm text-gray-500 hidden xl:table-cell">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="px-4 xl:px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-1 xl:space-x-2">
                            <a href="{{ route('admin.user.edit', $user) }}" class="p-1.5 xl:p-2 text-gray-500 hover:text-primary-600 transition">
                                ✏️
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.user.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 xl:p-2 text-gray-500 hover:text-red-600 transition">
                                    🗑️
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <span class="text-4xl mb-2 block">👥</span>
                        Belum ada user. <a href="{{ route('admin.user.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
    <div class="p-4 sm:p-6 border-t">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection

