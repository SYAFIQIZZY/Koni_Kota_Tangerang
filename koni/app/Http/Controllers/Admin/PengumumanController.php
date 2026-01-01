<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumen = Pengumuman::latest()->paginate(10);
        return view('admin.pengumuman.index', compact('pengumumen'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'konten' => 'required',
            'file' => 'nullable|file|mimes:pdf|max:10240', // Max 10MB PDF only
            'is_important' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);
        $validated['is_important'] = $request->has('is_important');
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file'] = $file->store('pengumuman', 'public');
        }

        Pengumuman::create($validated);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan!');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'konten' => 'required',
            'file' => 'nullable|file|mimes:pdf|max:10240', // Max 10MB PDF only
            'is_important' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);
        $validated['is_important'] = $request->has('is_important');
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('file')) {
            // Delete old file
            if ($pengumuman->file) {
                Storage::disk('public')->delete($pengumuman->file);
            }
            $file = $request->file('file');
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file'] = $file->store('pengumuman', 'public');
        }

        // Handle file deletion
        if ($request->has('hapus_file') && $pengumuman->file) {
            Storage::disk('public')->delete($pengumuman->file);
            $validated['file'] = null;
            $validated['file_name'] = null;
        }

        $pengumuman->update($validated);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui!');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        if ($pengumuman->file) {
            Storage::disk('public')->delete($pengumuman->file);
        }
        
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus!');
    }
}
