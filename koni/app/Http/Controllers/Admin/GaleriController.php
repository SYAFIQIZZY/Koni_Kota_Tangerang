<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->paginate(12);
        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'nullable|max:500',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'kategori' => 'required|in:umum,event,prestasi,kegiatan',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        // Encode image to base64 data URI and store in DB
        $file = $request->file('gambar');
        $mime = $file->getMimeType();
        $contents = file_get_contents($file->getRealPath());
        $validated['gambar'] = 'data:' . $mime . ';base64,' . base64_encode($contents);

        Galeri::create($validated);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil ditambahkan!');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'nullable|max:500',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'kategori' => 'required|in:umum,event,prestasi,kegiatan',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('gambar')) {
            // Replace with base64-encoded image data
            $file = $request->file('gambar');
            $mime = $file->getMimeType();
            $contents = file_get_contents($file->getRealPath());
            $validated['gambar'] = 'data:' . $mime . ';base64,' . base64_encode($contents);
        }

        $galeri->update($validated);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil diperbarui!');
    }

    public function destroy(Galeri $galeri)
    {
        // If old record stored a filesystem path, delete it; skip for base64
        if ($galeri->gambar && !str_starts_with($galeri->gambar, 'data:image/')) {
            Storage::disk('public')->delete($galeri->gambar);
        }
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil dihapus!');
    }
}

