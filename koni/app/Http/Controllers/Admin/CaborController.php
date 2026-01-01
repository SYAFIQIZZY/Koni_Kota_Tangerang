<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CaborController extends Controller
{
    public function index(Request $request)
    {
        $query = Cabor::query();

        // Jika user bukan admin, hanya tampilkan cabor milik user tersebut
        if (auth()->user()->role !== 'admin' && auth()->user()->cabor_id) {
            $query->where('id', auth()->user()->cabor_id);
        }

        // Pencarian berdasarkan nama, singkatan, atau kategori
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('singkatan', 'like', '%' . $search . '%')
                  ->orWhere('kategori', 'like', '%' . $search . '%')
                  ->orWhere('ketua', 'like', '%' . $search . '%');
            });
        }

        $cabors = $query->latest()->paginate(10)->withQueryString();
        return view('admin.cabor.index', compact('cabors'));
    }

    public function create()
    {
        // User cabor tidak bisa membuat cabor baru, hanya admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk membuat cabor baru.');
        }
        return view('admin.cabor.create');
    }

    public function store(Request $request)
    {
        // User cabor tidak bisa membuat cabor baru, hanya admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk membuat cabor baru.');
        }

        $validated = $request->validate([
            'nama' => 'required|max:255',
            'singkatan' => 'nullable|max:50',
            'icon' => 'nullable|max:50',
            'deskripsi' => 'nullable',
            'lokasi_latihan' => 'nullable|max:255',
            'jadwal_latihan' => 'nullable|max:255',
            'jadwal_senin' => 'nullable|max:255',
            'jadwal_selasa' => 'nullable|max:255',
            'jadwal_rabu' => 'nullable|max:255',
            'jadwal_kamis' => 'nullable|max:255',
            'jadwal_jumat' => 'nullable|max:255',
            'jadwal_sabtu' => 'nullable|max:255',
            'jadwal_minggu' => 'nullable|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ketua' => 'nullable|max:255',
            'pelatih' => 'nullable|max:255',
            'pelatih_2' => 'nullable|max:255',
            'pelatih_3' => 'nullable|max:255',
            'pelatih_4' => 'nullable|max:255',
            'asisten_pelatih' => 'nullable|max:255',
            'asisten_pelatih_2' => 'nullable|max:255',
            'asisten_pelatih_3' => 'nullable|max:255',
            'asisten_pelatih_4' => 'nullable|max:255',
            'kontak' => 'nullable|max:255',
            'is_unggulan' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['nama']);
        $validated['is_unggulan'] = $request->has('is_unggulan');
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('cabor', 'public');
        }

        Cabor::create($validated);

        return redirect()->route('admin.cabor.index')->with('success', 'Cabang Olahraga berhasil ditambahkan!');
    }

    public function edit(Cabor $cabor)
    {
        // Jika user bukan admin, pastikan hanya bisa edit cabor miliknya
        if (auth()->user()->role !== 'admin' && auth()->user()->cabor_id !== $cabor->id) {
            abort(403, 'Anda hanya dapat mengelola cabor Anda sendiri.');
        }
        return view('admin.cabor.edit', compact('cabor'));
    }

    public function update(Request $request, Cabor $cabor)
    {
        // Jika user bukan admin, pastikan hanya bisa update cabor miliknya
        if (auth()->user()->role !== 'admin' && auth()->user()->cabor_id !== $cabor->id) {
            abort(403, 'Anda hanya dapat mengelola cabor Anda sendiri.');
        }

        $validated = $request->validate([
            'nama' => 'required|max:255',
            'singkatan' => 'nullable|max:50',
            'icon' => 'nullable|max:50',
            'deskripsi' => 'nullable',
            'lokasi_latihan' => 'nullable|max:255',
            'jadwal_latihan' => 'nullable|max:255',
            'jadwal_senin' => 'nullable|max:255',
            'jadwal_selasa' => 'nullable|max:255',
            'jadwal_rabu' => 'nullable|max:255',
            'jadwal_kamis' => 'nullable|max:255',
            'jadwal_jumat' => 'nullable|max:255',
            'jadwal_sabtu' => 'nullable|max:255',
            'jadwal_minggu' => 'nullable|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ketua' => 'nullable|max:255',
            'pelatih' => 'nullable|max:255',
            'pelatih_2' => 'nullable|max:255',
            'pelatih_3' => 'nullable|max:255',
            'pelatih_4' => 'nullable|max:255',
            'asisten_pelatih' => 'nullable|max:255',
            'asisten_pelatih_2' => 'nullable|max:255',
            'asisten_pelatih_3' => 'nullable|max:255',
            'asisten_pelatih_4' => 'nullable|max:255',
            'kontak' => 'nullable|max:255',
            'is_unggulan' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['nama']);
        $validated['is_unggulan'] = $request->has('is_unggulan');
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('gambar')) {
            if ($cabor->gambar) {
                Storage::disk('public')->delete($cabor->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('cabor', 'public');
        }

        $cabor->update($validated);

        return redirect()->route('admin.cabor.index')->with('success', 'Cabang Olahraga berhasil diperbarui!');
    }

    public function destroy(Cabor $cabor)
    {
        // Hanya admin yang bisa menghapus cabor
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat menghapus cabor.');
        }

        if ($cabor->gambar) {
            Storage::disk('public')->delete($cabor->gambar);
        }
        
        $cabor->delete();

        return redirect()->route('admin.cabor.index')->with('success', 'Cabang Olahraga berhasil dihapus!');
    }
}

