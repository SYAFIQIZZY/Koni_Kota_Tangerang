@extends('layouts.admin')

@section('title', 'Struktur Organisasi')
@section('page-title', 'Struktur Organisasi')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h3 class="text-xl font-bold text-gray-900">Struktur Organisasi</h3>
        <p class="text-sm text-gray-500">Kelola semua jabatan, urutan, dan foto struktur organisasi.</p>
    </div>
    <a href="{{ route('admin.struktur.create') }}" class="btn-admin inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-xl hover:bg-primary-700 shadow">
        + Tambah Jabatan
    </a>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
    <!-- Filters -->
    <div class="p-4 border-b border-gray-100 bg-gray-50">
        <form method="GET" action="{{ route('admin.struktur.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Cari Nama / Jabatan</label>
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Ketik nama atau jabatan" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Kategori</label>
                <select name="category" class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ ($activeCategory ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button class="btn-admin px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">Filter</button>
                <a href="{{ route('admin.struktur.index') }}" class="px-4 py-2 border border-gray-200 rounded-lg text-gray-700">Reset</a>
            </div>
        </form>
        @if(($q ?? '') !== '' || ($activeCategory ?? '') !== '')
            <div class="mt-3 text-xs text-gray-500">Menampilkan {{ count($positions) }} hasil.</div>
        @endif
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Foto</th>
                    <th class="px-4 py-3 text-left">Nama</th>
                    <th class="px-4 py-3 text-left">Jabatan / Title</th>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-left">Urutan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($positions as $item)
                <tr class="table-row">
                    <td class="px-4 py-3">
                        <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-100 border flex items-center justify-center">
                            @if($item->photo_path)
                                <img src="{{ $item->photo_path }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-sm font-semibold text-gray-500">{{ strtoupper(substr($item->name,0,1)) }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 font-semibold text-gray-900">{{ $item->name }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $item->title ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $categories[$item->category] ?? $item->category }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $item->sort_order }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.struktur.edit', $item) }}" class="text-primary-600 hover:text-primary-800 font-semibold">Edit</a>
                        <form action="{{ route('admin.struktur.destroy', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus data ini?')" class="text-red-600 hover:text-red-700 font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data struktur. Tambahkan jabatan pertama.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
