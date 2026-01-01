<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Cabor;
use App\Models\Event;
use App\Models\Galeri;
use App\Models\Pengumuman;
use App\Models\StrukturPosition;

class FrontendController extends Controller
{
    public function home()
    {
        $caborUnggulan = Cabor::active()->unggulan()->take(3)->get();
        $beritaTerbaru = Berita::published()->latest('tanggal_publikasi')->take(3)->get();
        $pengumumanAktif = Pengumuman::active()->latest()->take(3)->get();
        $eventMendatang = Event::active()->upcoming()->orderBy('tanggal_mulai')->take(3)->get();
        $totalCabor = Cabor::active()->count();

        return view('frontend.home', compact(
            'caborUnggulan',
            'beritaTerbaru',
            'pengumumanAktif',
            'eventMendatang',
            'totalCabor'
        ));
    }

    public function profil()
    {
        return view('frontend.profil');
    }

    public function strukturOrganisasi()
    {
        $positions = StrukturPosition::orderBy('category')->orderBy('sort_order')->get()->groupBy('category');
        return view('frontend.struktur-organisasi', compact('positions'));
    }

    public function cabor()
    {
        $caborPermainan = Cabor::active()->where('kategori', 'permainan')->orderBy('nama')->get();
        $caborTerukur = Cabor::active()->where('kategori', 'terukur')->orderBy('nama')->get();
        $caborBeladiri = Cabor::active()->where('kategori', 'beladiri')->orderBy('nama')->get();
        $caborKonsentrasi = Cabor::active()->where('kategori', 'konsentrasi')->orderBy('nama')->get();
        $badanFungsional = Cabor::active()->where('kategori', 'fungsional')->orderBy('nama')->get();
        
        return view('frontend.cabor', compact(
            'caborPermainan',
            'caborTerukur', 
            'caborBeladiri',
            'caborKonsentrasi',
            'badanFungsional'
        ));
    }

    public function caborDetail($slug)
    {
        $cabor = Cabor::where('slug', $slug)->active()->firstOrFail();
        return view('frontend.cabor-detail', compact('cabor'));
    }

    public function berita()
    {
        $beritas = Berita::published()->latest('tanggal_publikasi')->paginate(9);
        return view('frontend.berita', compact('beritas'));
    }

    public function beritaDetail($slug)
    {
        $berita = Berita::where('slug', $slug)->published()->firstOrFail();
        $beritaLainnya = Berita::published()
            ->where('id', '!=', $berita->id)
            ->latest('tanggal_publikasi')
            ->take(3)
            ->get();
        return view('frontend.berita-detail', compact('berita', 'beritaLainnya'));
    }

    public function galeri()
    {
        $galeris = Galeri::active()->latest()->paginate(12);
        return view('frontend.galeri', compact('galeris'));
    }

    public function event()
    {
        $events = Event::active()->orderBy('tanggal_mulai', 'desc')->paginate(9);
        return view('frontend.event', compact('events'));
    }

    public function eventDetail($slug)
    {
        $event = Event::where('slug', $slug)->active()->firstOrFail();
        return view('frontend.event-detail', compact('event'));
    }

    public function pengumuman()
    {
        $pengumumen = Pengumuman::active()->latest()->paginate(10);
        return view('frontend.pengumuman', compact('pengumumen'));
    }

    public function pengumumanDetail($slug)
    {
        $pengumuman = Pengumuman::where('slug', $slug)->active()->firstOrFail();
        return view('frontend.pengumuman-detail', compact('pengumuman'));
    }

    public function kontak()
    {
        return view('frontend.kontak');
    }
}

