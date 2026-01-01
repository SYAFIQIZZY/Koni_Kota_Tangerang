@extends('layouts.admin')

@section('title', 'Edit Pengumuman')
@section('page-title', 'Edit Pengumuman')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
        <div class="p-4 sm:p-6 border-b">
            <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Edit Pengumuman</h3>
        </div>
        
        <form action="{{ route('admin.pengumuman.update', $pengumuman) }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-4 sm:space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul Pengumuman *</label>
                <input type="text" name="judul" value="{{ old('judul', $pengumuman->judul) }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                @error('judul')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Konten Pengumuman *</label>
                <textarea name="konten" rows="8" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none" required>{{ old('konten', $pengumuman->konten) }}</textarea>
                @error('konten')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">File PDF (Lampiran)</label>
                
                @if($pengumuman->file)
                <div class="mb-4 p-3 sm:p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <div class="flex items-center space-x-2 sm:space-x-3">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zM6 20V4h7v5h5v11H6z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900 text-sm sm:text-base truncate">{{ $pengumuman->file_name ?? 'File PDF' }}</p>
                                <a href="{{ asset('storage/' . $pengumuman->file) }}" target="_blank" class="text-xs sm:text-sm text-primary-600 hover:underline">Lihat File</a>
                            </div>
                        </div>
                        <label class="flex items-center space-x-2 text-red-600 cursor-pointer hover:text-red-700">
                            <input type="checkbox" name="hapus_file" value="1" class="w-4 h-4 text-red-600 border-gray-300 rounded">
                            <span class="text-xs sm:text-sm">Hapus File</span>
                        </label>
                    </div>
                </div>
                @endif
                
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 sm:p-6 text-center hover:border-primary-500 transition">
                    <input type="file" name="file" id="file" accept=".pdf" class="hidden" onchange="updateFileName(this)">
                    <label for="file" class="cursor-pointer">
                        <div class="flex flex-col items-center">
                            <svg class="w-10 h-10 sm:w-12 sm:h-12 text-gray-400 mb-2 sm:mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <p class="text-gray-600 mb-1 text-sm sm:text-base">{{ $pengumuman->file ? 'Ganti file PDF' : 'Klik untuk upload file PDF' }}</p>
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
                    <input type="checkbox" name="is_important" value="1" {{ old('is_important', $pengumuman->is_important) ? 'checked' : '' }} class="w-4 h-4 sm:w-5 sm:h-5 text-red-600 border-gray-300 rounded focus:ring-red-500">
                    <span class="text-sm font-medium text-gray-700">🔴 Tandai sebagai Penting</span>
                </label>
                <label class="flex items-center space-x-2 sm:space-x-3">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pengumuman->is_active) ? 'checked' : '' }} class="w-4 h-4 sm:w-5 sm:h-5 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                    <span class="text-sm font-medium text-gray-700">Aktifkan</span>
                </label>
            </div>
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-4 border-t">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition text-sm sm:text-base">
                    Update Pengumuman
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
