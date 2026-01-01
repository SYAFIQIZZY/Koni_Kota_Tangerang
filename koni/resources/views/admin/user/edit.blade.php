@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
        <div class="p-4 sm:p-6 border-b">
            <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Edit User</h3>
        </div>
        
        <form action="{{ route('admin.user.update', $user) }}" method="POST" class="p-4 sm:p-6 space-y-4 sm:space-y-6">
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
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                <select name="role" id="role" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="cabor" {{ old('role', $user->role) == 'cabor' ? 'selected' : '' }}>Cabor</option>
                </select>
                @error('role')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div id="cabor-field" style="display: {{ old('role', $user->role) == 'cabor' ? 'block' : 'none' }};">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cabang Olahraga {{ old('role', $user->role) == 'cabor' ? '*' : '' }}</label>
                <select name="cabor_id" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="">Pilih Cabor</option>
                    @foreach(\App\Models\Cabor::orderBy('nama')->get() as $cabor)
                        <option value="{{ $cabor->id }}" {{ old('cabor_id', $user->cabor_id) == $cabor->id ? 'selected' : '' }}>{{ $cabor->nama }}</option>
                    @endforeach
                </select>
                @error('cabor_id')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <script>
                document.getElementById('role').addEventListener('change', function() {
                    const caborField = document.getElementById('cabor-field');
                    const caborSelect = caborField.querySelector('select');
                    if (this.value === 'cabor') {
                        caborField.style.display = 'block';
                        caborSelect.required = true;
                    } else {
                        caborField.style.display = 'none';
                        caborSelect.required = false;
                        if (this.value !== 'cabor') {
                            caborSelect.value = '';
                        }
                    }
                });
            </script>
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-4 border-t">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition text-sm sm:text-base">
                    Update User
                </button>
                <a href="{{ route('admin.user.index') }}" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center text-sm sm:text-base">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

