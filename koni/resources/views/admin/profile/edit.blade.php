@extends('layouts.admin')

@section('title', 'Edit Profil')
@section('page-title', 'Edit Profil')

@section('content')
<div class="max-w-4xl mx-auto">
    @if(session('success'))
    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
        <div class="p-4 sm:p-6 border-b">
            <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Edit Profil</h3>
            <p class="text-sm text-gray-600 mt-1">Ubah email dan password Anda</p>
        </div>
        
        <form action="{{ route('admin.profile.update') }}" method="POST" class="p-4 sm:p-6 space-y-4 sm:space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                @error('name')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                @error('email')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="pt-4 border-t">
                <h4 class="text-sm font-semibold text-gray-700 mb-4">Ubah Password</h4>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                <input type="password" name="password" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password</p>
                @error('password')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>
            
            @if($user->cabor)
            <div class="pt-4 border-t">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm font-medium text-blue-900 mb-1">Cabang Olahraga</p>
                    <p class="text-sm text-blue-700">{{ $user->cabor->nama }}</p>
                    <p class="text-xs text-blue-600 mt-1">Cabang olahraga tidak dapat diubah</p>
                </div>
            </div>
            @endif
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-4 border-t">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition text-sm sm:text-base">
                    Simpan Perubahan
                </button>
                @if(auth()->user()->role === 'cabor')
                <a href="{{ route('admin.cabor.index') }}" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center text-sm sm:text-base">
                    Batal
                </a>
                @else
                <a href="{{ route('admin.dashboard') }}" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center text-sm sm:text-base">
                    Batal
                </a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
