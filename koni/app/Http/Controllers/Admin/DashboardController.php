<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Cabor;
use App\Models\Event;
use App\Models\Galeri;
use App\Models\Pengumuman;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'berita' => Berita::count(),
            'galeri' => Galeri::count(),
            'pengumuman' => Pengumuman::count(),
            'cabor' => Cabor::count(),
            'event' => Event::count(),
        ];

        $recentBerita = Berita::latest()->take(5)->get();
        $recentPengumuman = Pengumuman::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBerita', 'recentPengumuman'));
    }
}

