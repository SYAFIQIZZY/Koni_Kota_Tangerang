@extends('layouts.admin')

@section('title', 'Edit Cabang Olahraga')
@section('page-title', 'Edit Cabang Olahraga')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="admin-card bg-white rounded-lg sm:rounded-xl shadow-sm">
        <div class="p-4 sm:p-6 border-b">
            <h3 class="font-semibold text-gray-900 text-base sm:text-lg">Edit Cabor</h3>
        </div>
        
        <form action="{{ route('admin.cabor.update', $cabor) }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-4 sm:space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Cabor *</label>
                    <input type="text" name="nama" value="{{ old('nama', $cabor->nama) }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                    <select name="kategori" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                        <option value="permainan" {{ old('kategori', $cabor->kategori) == 'permainan' ? 'selected' : '' }}>Cabang Olahraga Permainan</option>
                        <option value="terukur" {{ old('kategori', $cabor->kategori) == 'terukur' ? 'selected' : '' }}>Cabang Olahraga Terukur</option>
                        <option value="beladiri" {{ old('kategori', $cabor->kategori) == 'beladiri' ? 'selected' : '' }}>Cabang Olahraga Beladiri</option>
                        <option value="konsentrasi" {{ old('kategori', $cabor->kategori) == 'konsentrasi' ? 'selected' : '' }}>Cabang Olahraga Konsentrasi</option>
                        <option value="fungsional" {{ old('kategori', $cabor->kategori) == 'fungsional' ? 'selected' : '' }}>Badan Fungsional</option>
                    </select>
                </div>
            </div>
            
            <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Singkatan</label>
                    <input type="text" name="singkatan" value="{{ old('singkatan', $cabor->singkatan) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Icon (emoji)</label>
                    <input type="text" name="icon" value="{{ old('icon', $cabor->icon) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
            </div>
            
            <!-- Section: Kepengurusan -->
            <div class="border-t pt-4 sm:pt-6">
                <h4 class="font-semibold text-gray-800 mb-3 sm:mb-4 text-sm sm:text-base">Kepengurusan</h4>
                
                <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ketua</label>
                        <input type="text" name="ketua" value="{{ old('ketua', $cabor->ketua) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama Ketua">
                    </div>
                </div>
                
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mt-3 sm:mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pelatih 1</label>
                        <input type="text" name="pelatih" value="{{ old('pelatih', $cabor->pelatih) }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama Pelatih 1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pelatih 2</label>
                        <input type="text" name="pelatih_2" value="{{ old('pelatih_2', $cabor->pelatih_2 ?? '') }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama Pelatih 2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pelatih 3</label>
                        <input type="text" name="pelatih_3" value="{{ old('pelatih_3', $cabor->pelatih_3 ?? '') }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama Pelatih 3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pelatih 4</label>
                        <input type="text" name="pelatih_4" value="{{ old('pelatih_4', $cabor->pelatih_4 ?? '') }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama Pelatih 4">
                    </div>
                </div>
                
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mt-3 sm:mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Asisten Pelatih 1</label>
                        <input type="text" name="asisten_pelatih" value="{{ old('asisten_pelatih', $cabor->asisten_pelatih) }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama Asisten Pelatih 1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Asisten Pelatih 2</label>
                        <input type="text" name="asisten_pelatih_2" value="{{ old('asisten_pelatih_2', $cabor->asisten_pelatih_2 ?? '') }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama Asisten Pelatih 2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Asisten Pelatih 3</label>
                        <input type="text" name="asisten_pelatih_3" value="{{ old('asisten_pelatih_3', $cabor->asisten_pelatih_3 ?? '') }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama Asisten Pelatih 3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Asisten Pelatih 4</label>
                        <input type="text" name="asisten_pelatih_4" value="{{ old('asisten_pelatih_4', $cabor->asisten_pelatih_4 ?? '') }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama Asisten Pelatih 4">
                    </div>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">{{ old('deskripsi', $cabor->deskripsi) }}</textarea>
            </div>
            
            <!-- Section: Latihan -->
            <div class="border-t pt-4 sm:pt-6">
                <h4 class="font-semibold text-gray-800 mb-3 sm:mb-4 text-sm sm:text-base">Informasi Latihan</h4>
                
                <div class="mb-4 sm:mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Latihan</label>
                    <input type="text" name="lokasi_latihan" value="{{ old('lokasi_latihan', $cabor->lokasi_latihan) }}" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3 sm:mb-4">Jadwal Latihan (Per Hari)</label>
                    <div class="grid sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Senin</label>
                            <input type="text" name="jadwal_senin" value="{{ old('jadwal_senin', $cabor->jadwal_senin ?? '') }}" class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Contoh: 16:00-18:00">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Selasa</label>
                            <input type="text" name="jadwal_selasa" value="{{ old('jadwal_selasa', $cabor->jadwal_selasa ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm" placeholder="Contoh: 16:00-18:00">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Rabu</label>
                            <input type="text" name="jadwal_rabu" value="{{ old('jadwal_rabu', $cabor->jadwal_rabu ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm" placeholder="Contoh: 16:00-18:00">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Kamis</label>
                            <input type="text" name="jadwal_kamis" value="{{ old('jadwal_kamis', $cabor->jadwal_kamis ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm" placeholder="Contoh: 16:00-18:00">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Jumat</label>
                            <input type="text" name="jadwal_jumat" value="{{ old('jadwal_jumat', $cabor->jadwal_jumat ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm" placeholder="Contoh: 16:00-18:00">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Sabtu</label>
                            <input type="text" name="jadwal_sabtu" value="{{ old('jadwal_sabtu', $cabor->jadwal_sabtu ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm" placeholder="Contoh: 16:00-18:00">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Minggu</label>
                            <input type="text" name="jadwal_minggu" value="{{ old('jadwal_minggu', $cabor->jadwal_minggu ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm" placeholder="Contoh: 16:00-18:00">
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Kosongkan jika tidak ada latihan pada hari tersebut</p>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kontak</label>
                <input type="text" name="kontak" value="{{ old('kontak', $cabor->kontak) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar</label>
                @if($cabor->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $cabor->gambar) }}" alt="" class="w-40 h-24 object-cover rounded-lg">
                </div>
                @endif
                <input type="file" name="gambar" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>
            
            <div class="flex flex-wrap gap-6">
                <label class="flex items-center space-x-3">
                    <input type="checkbox" name="is_unggulan" value="1" {{ old('is_unggulan', $cabor->is_unggulan) ? 'checked' : '' }} class="w-5 h-5 text-yellow-600 border-gray-300 rounded focus:ring-yellow-500">
                    <span class="text-sm font-medium text-gray-700">Cabor Unggulan</span>
                </label>
                <label class="flex items-center space-x-3">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $cabor->is_active) ? 'checked' : '' }} class="w-5 h-5 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                    <span class="text-sm font-medium text-gray-700">Aktifkan</span>
                </label>
            </div>
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-4 border-t">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition text-sm sm:text-base">
                    Update Cabor
                </button>
                <a href="{{ route('admin.cabor.index') }}" class="w-full sm:w-auto px-6 py-2.5 sm:py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center text-sm sm:text-base">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

