@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')
@section('page-title', 'Tambah Pengumuman')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
        <div class="p-4 sm:p-6 border-b">
            <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Form Tambah Pengumuman</h3>
        </div>
        
        <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-4 sm:space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul Pengumuman *</label>
                <input type="text" name="judul" value="{{ old('judul') }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                @error('judul')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Konten Pengumuman *</label>
                <textarea name="konten" rows="8" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none" required>{{ old('konten') }}</textarea>
                @error('konten')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">File PDF (Lampiran)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 sm:p-6 text-center hover:border-primary-500 transition">
                    <input type="file" name="file" id="file" accept=".pdf" class="hidden" onchange="updateFileName(this)">
                    <label for="file" class="cursor-pointer">
                        <div class="flex flex-col items-center">
                            <svg class="w-10 h-10 sm:w-12 sm:h-12 text-gray-400 mb-2 sm:mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <p class="text-gray-600 mb-1 text-sm sm:text-base">Klik untuk upload file PDF</p>
                            <p class="text-xs text-gray-500">Maksimal 10MB</p>
                        </div>
                    </label>
                    <p id="file-name" class="text-xs sm:text-sm text-primary-600 mt-2 hidden"></p>
                </div>
                @error('file')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex flex-wrap gap-4 sm:gap-6">
                <label class="flex items-center space-x-2 sm:space-x-3">
                    <input type="checkbox" name="is_important" value="1" {{ old('is_important') ? 'checked' : '' }} class="w-4 h-4 sm:w-5 sm:h-5 text-red-600 border-gray-300 rounded focus:ring-red-500">
                    <span class="text-sm font-medium text-gray-700">🔴 Tandai sebagai Penting</span>
                </label>
                <label class="flex items-center space-x-2 sm:space-x-3">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 sm:w-5 sm:h-5 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                    <span class="text-sm font-medium text-gray-700">Aktifkan</span>
                </label>
            </div>
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-4 border-t">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition text-sm sm:text-base">
                    Simpan Pengumuman
                </button>
                <a href="{{ route('admin.pengumuman.index') }}" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center text-sm sm:text-base">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function updateFileName(input) {
    const fileNameEl = document.getElementById('file-name');
    if (input.files.length > 0) {
        fileNameEl.textContent = '📄 ' + input.files[0].name;
        fileNameEl.classList.remove('hidden');
    } else {
        fileNameEl.classList.add('hidden');
    }
}
</script>
@endsection
