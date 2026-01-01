@extends('layouts.admin')

@section('title', 'Edit Jabatan')
@section('page-title', 'Edit Jabatan Struktur')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
    <form action="{{ route('admin.struktur.update', $position) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
            <select name="category" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                <option value="">Pilih kategori</option>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" {{ old('category', $position->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                <input type="text" name="name" value="{{ old('name', $position->name) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan/Title</label>
                <input type="text" name="title" value="{{ old('title', $position->title) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="contoh: Ketua Umum">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $position->sort_order) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Angka lebih kecil tampil lebih atas.</p>
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">Foto (opsional)</label>
                <input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-600">
                <p class="text-xs text-gray-500">Max 2MB.</p>
                @if($position->photo_path)
                    <div class="mt-2 flex items-center space-x-3">
                        <div class="w-16 h-16 rounded-full overflow-hidden bg-gray-100 border">
                            <img src="{{ $position->photo_path }}" alt="Preview" class="w-full h-full object-cover">
                        </div>
                        <span class="text-xs text-gray-500">Foto saat ini</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('admin.struktur.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700">Batal</a>
            <button type="submit" class="btn-admin inline-flex items-center px-5 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition shadow">Simpan</button>
        </div>
    </form>
</div>
@endsection
