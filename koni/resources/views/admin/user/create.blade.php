@extends('layouts.admin')

@section('title', 'Tambah User')
@section('page-title', 'Tambah User')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
        <div class="p-4 sm:p-6 border-b">
            <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Form Tambah User</h3>
        </div>
        
        <form action="{{ route('admin.user.store') }}" method="POST" class="p-4 sm:p-6 space-y-4 sm:space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                @error('name')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                @error('email')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                <input type="password" name="password" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                @error('password')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                <select name="role" id="role" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="cabor" {{ old('role') == 'cabor' ? 'selected' : '' }}>Cabor</option>
                </select>
                @error('role')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div id="cabor-field" style="display: none;">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cabang Olahraga *</label>
                <select name="cabor_id" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="">Pilih Cabor</option>
                    @foreach(\App\Models\Cabor::orderBy('nama')->get() as $cabor)
                        <option value="{{ $cabor->id }}" {{ old('cabor_id') == $cabor->id ? 'selected' : '' }}>{{ $cabor->nama }}</option>
                    @endforeach
                </select>
                @error('cabor_id')
                <p class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <script>
                document.getElementById('role').addEventListener('change', function() {
                    const caborField = document.getElementById('cabor-field');
                    if (this.value === 'cabor') {
                        caborField.style.display = 'block';
                        caborField.querySelector('select').required = true;
                    } else {
                        caborField.style.display = 'none';
                        caborField.querySelector('select').required = false;
                        caborField.querySelector('select').value = '';
                    }
                });
                
                // Trigger on page load if role is already set
                if (document.getElementById('role').value === 'cabor') {
                    document.getElementById('cabor-field').style.display = 'block';
                    document.getElementById('cabor-field').querySelector('select').required = true;
                }
            </script>
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-4 border-t">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition text-sm sm:text-base">
                    Simpan User
                </button>
                <a href="{{ route('admin.user.index') }}" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center text-sm sm:text-base">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

