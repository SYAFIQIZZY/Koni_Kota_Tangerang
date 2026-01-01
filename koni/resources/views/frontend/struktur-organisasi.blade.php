@extends('layouts.frontend')

@section('title', 'Struktur Organisasi - KONI Kota Tangerang')

@section('content')
<style>
    .org-tree {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    }
    .org-level {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 1.25rem;
        position: relative;
        width: 100%;
    }
    .org-card {
        position: relative;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .org-card:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 20px 40px -12px rgba(0,0,0,0.25);
    }
    .connector-down {
        width: 3px;
        height: 50px;
        background: linear-gradient(to bottom, #C41E3A, #ef5043, #C41E3A);
        margin: 1.5rem auto;
        border-radius: 2px;
        box-shadow: 0 2px 8px rgba(196, 30, 58, 0.3);
    }
    .connector-horizontal {
        height: 3px;
        background: linear-gradient(to right, #C41E3A, #ef5043, #C41E3A);
        position: relative;
        border-radius: 2px;
    }
    .connector-branch {
        position: relative;
    }
    .connector-branch::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 3px;
        height: 25px;
        background: linear-gradient(to bottom, #C41E3A, #ef5043);
        border-radius: 2px;
    }
    
    /* Enhanced card styles */
    .org-card-enhanced {
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    /* Better spacing for mobile */
    @media (max-width: 640px) {
        .org-level {
            gap: 1rem;
        }
        .connector-down {
            height: 30px;
            margin: 1rem auto;
        }
    }
</style>

@php
    $getFirst = fn($group, $defaultName, $defaultTitle) => [
        'name' => $group->first()->name ?? $defaultName,
        'title' => $group->first()->title ?? $defaultTitle,
        'photo' => $group->first()->photo_path ?? null,
    ];

    $ketuaGroup = $positions['ketua-umum'] ?? collect();
    $ketua = $getFirst($ketuaGroup, 'H. DIRMAN', 'Ketua Umum');
    $ketuaPhoto = $ketua['photo'] ?? null;

    $wakilKetua = $positions['wakil-ketua'] ?? collect();
    $sekretariat = $positions['sekretariat'] ?? collect();
    $bendahara = $positions['bendahara'] ?? collect();
    $audit = $positions['audit'] ?? collect();

    $bidangMap = [
        'bidang-pembinaan-prestasi' => 'Bidang Pembinaan Prestasi',
        'bidang-pendidikan-penataran' => 'Bidang Pendidikan & Penataran',
        'bidang-sport-science' => 'Bidang Sport Science & IPTEK',
        'bidang-kesehatan' => 'Bidang Kesehatan, Psikologi & Nutrisi',
        'bidang-pembinaan-organisasi' => 'Bidang Pembinaan Organisasi',
        'bidang-hukum' => 'Bidang Pembinaan Hukum',
        'bidang-litbang' => 'Bidang Penelitian & Pengembangan',
        'bidang-perencanaan-anggaran' => 'Bidang Perencanaan & Anggaran',
        'bidang-umum-perlengkapan' => 'Bidang Umum & Perlengkapan',
        'bidang-pengumpulan-data' => 'Bidang Pengumpulan Data',
        'bidang-media-humas' => 'Bidang Media Humas',
        'bidang-kerjasama-hal' => 'Bidang Kerjasama & HAL',
        'bidang-sdm-kesejahteraan' => 'Bidang SDM & Kesejahteraan',
    ];

    $bidangData = collect($bidangMap)->map(function ($label, $key) use ($positions) {
        $items = $positions[$key] ?? collect();
        $ketua = $items->first(function ($i) {
            return stripos($i->title ?? '', 'ketua') !== false;
        }) ?: $items->first();
        $anggota = $items->filter(fn($i) => $ketua ? $i->id !== $ketua->id : true);
        return compact('label', 'ketua', 'anggota');
    });

    $dewanPenyantun = ($positions['dewan-penyantun'] ?? collect())->pluck('name')->all();
    if (empty($dewanPenyantun)) {
        $dewanPenyantun = [
            'Gatot Wibowo, S.Ip',
            'Tengku Iwan Jayasyah Putra, ST',
            'Sutikno Slamet, SH',
            'Drs. H. Marsudi Haryo Putro',
            'Dr. Asep Ferry Bastian, SE., MM.',
            'Larigau Samad, SH., MH.',
            'Theresia Megawati Wijaya, SE',
            'Wawan Kuswanto, SE., M.Si',
            'Irman Pujahendra, S.Ip',
            'Sumarti, S.Ip, M.Ip',
            'Dwi W.',
            'Sri Radjasa Chandra',
            'Kadispora Kota Tangerang',
            'Kadisdik Kota Tangerang',
            'Kadisnaker Kota Tangerang',
            'Kadisdukcapil Kota Tangerang',
            'Rektor UNIS',
            'Rektor UMT',
            'Rektor Univ. Raharja',
            'Rektor Univ. Yatsi Madani',
            'Rektor STISIP Yuppentek',
        ];
    }
@endphp

<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Struktur Organisasi</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Pengurus KONI Kota Tangerang Periode 2021-2025</p>
    </div>
</section>

<!-- Struktur Organisasi Bagan -->
<section class="py-8 sm:py-16 bg-gradient-to-b from-gray-50 to-white overflow-x-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="org-tree min-w-[320px] sm:min-w-[600px] lg:min-w-[900px]">
            
            <!-- Level 1: Pelindung -->
            <div class="org-level mb-6" data-aos="fade-down">
                <div class="org-card w-full max-w-lg mx-auto">
                    <div class="bg-gradient-to-br from-navy-800 via-navy-700 to-navy-900 rounded-2xl px-6 sm:px-8 lg:px-10 py-5 sm:py-6 shadow-2xl border border-navy-600/30">
                        <div class="flex flex-col sm:flex-row items-center justify-center space-y-3 sm:space-y-0 sm:space-x-4 text-center sm:text-left">
                            <span class="text-3xl sm:text-4xl">🛡️</span>
                            <div>
                                <p class="text-white font-bold text-lg sm:text-xl mb-1">PELINDUNG</p>
                                <p class="text-white/80 text-sm sm:text-base leading-relaxed">Wali Kota, Wakil Wali Kota, DPRD, KAPOLRES, DANDIM, Kejaksaan, Pengadilan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="connector-down" data-aos="fade-down" data-aos-delay="50"></div>
            
            <!-- Level 2: Dewan Penyantun & Dewan Kehormatan -->
            <div class="org-level gap-5 sm:gap-6 lg:gap-8 mb-6" data-aos="fade-down" data-aos-delay="100">
                <div class="org-card w-full sm:w-auto flex-1 min-w-[200px] max-w-[280px]">
                    <div class="bg-gradient-to-br from-secondary-500 via-secondary-600 to-secondary-700 rounded-xl sm:rounded-2xl px-5 sm:px-6 py-4 sm:py-5 shadow-xl border border-secondary-400/20">
                        <p class="text-white font-bold text-base sm:text-lg mb-1">DEWAN PENYANTUN</p>
                        <p class="text-white/90 text-sm font-medium">{{ count($dewanPenyantun) }} Anggota</p>
                    </div>
                </div>
                <div class="org-card w-full sm:w-auto flex-1 min-w-[200px] max-w-[280px]">
                    <div class="bg-gradient-to-br from-secondary-400 via-secondary-500 to-secondary-600 rounded-xl sm:rounded-2xl px-5 sm:px-6 py-4 sm:py-5 shadow-xl border border-secondary-300/20">
                        <p class="text-white font-bold text-base sm:text-lg mb-1">DEWAN KEHORMATAN</p>
                        <p class="text-white/90 text-sm font-medium">Hadi, B.Sc</p>
                    </div>
                </div>
            </div>
            
            <div class="connector-down" data-aos="fade-down" data-aos-delay="150"></div>
            
            <!-- Level 3: Ketua Umum -->
                <div class="org-level mb-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="org-card w-full max-w-sm mx-auto">
                        <div class="bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 rounded-2xl sm:rounded-3xl px-8 sm:px-10 lg:px-12 py-6 sm:py-8 shadow-2xl border-4 border-primary-400/50">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto bg-white rounded-full flex items-center justify-center mb-4 shadow-xl overflow-hidden ring-4 ring-primary-300/50">
                                @if($ketuaPhoto)
                                    <img src="{{ $ketuaPhoto }}" alt="{{ $ketua['name'] }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <span class="text-4xl sm:text-5xl text-primary-600 font-bold">{{ strtoupper(substr($ketua['name'],0,1)) }}</span>
                                @endif
                            </div>
                            <p class="text-white font-bold text-xl sm:text-2xl mb-1">{{ $ketua['name'] }}</p>
                            <p class="text-white/90 font-semibold text-base sm:text-lg">{{ $ketua['title'] }}</p>
                        </div>
                    </div>
                </div>
            
            <div class="connector-down" data-aos="fade-down" data-aos-delay="250"></div>
            
            <!-- Level 4: Wakil Ketua -->
            <div class="org-level gap-4 sm:gap-5 mb-6" data-aos="fade-up" data-aos-delay="300">
                @forelse($wakilKetua as $wakil)
                <div class="org-card w-full sm:w-auto flex-1 min-w-[160px] max-w-[220px]">
                    <div class="bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 rounded-xl sm:rounded-2xl px-4 sm:px-5 py-4 sm:py-5 shadow-xl border border-blue-400/30">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 mx-auto bg-white rounded-full flex items-center justify-center mb-3 shadow-lg overflow-hidden ring-2 ring-blue-300/50">
                            @if($wakil->photo_path)
                                <img src="{{ $wakil->photo_path }}" alt="{{ $wakil->name }}" class="w-full h-full object-cover" loading="lazy">
                            @else
                                <span class="text-2xl sm:text-3xl text-blue-600 font-bold">{{ strtoupper(substr($wakil->name,0,1)) }}</span>
                            @endif
                        </div>
                        <p class="text-white font-bold text-sm sm:text-base mb-1">{{ $wakil->name }}</p>
                        <p class="text-white/90 text-xs sm:text-sm font-medium">{{ $wakil->title }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 w-full text-center py-4">Data Wakil Ketua belum tersedia.</p>
                @endforelse
            </div>
            
            <div class="connector-down" data-aos="fade-down" data-aos-delay="350"></div>
            
            <!-- Level 5: Sekretariat, Bendahara, Audit (tiap orang per kotak) -->
            <div class="org-level gap-4 sm:gap-5 lg:gap-6 mb-6 flex-wrap" data-aos="fade-up" data-aos-delay="400">
                <!-- Sekretariat -->
                <div class="org-card w-full sm:w-auto flex-1 min-w-[240px] max-w-[320px]">
                    <div class="bg-gradient-to-br from-indigo-500 via-indigo-600 to-indigo-700 rounded-xl sm:rounded-2xl px-5 sm:px-6 py-4 sm:py-5 shadow-xl border border-indigo-400/30">
                        <p class="text-white font-bold text-sm sm:text-base mb-4 flex items-center gap-2">
                            <span>📋</span> SEKRETARIAT
                        </p>
                        <div class="grid grid-cols-1 gap-2.5">
                            @forelse($sekretariat as $sek)
                            @php $foto = $sek->photo_path ?? null; @endphp
                            <div class="bg-white/15 backdrop-blur-sm rounded-lg px-3.5 py-2.5 flex items-center space-x-3 border border-white/20">
                                <div class="w-11 h-11 rounded-full overflow-hidden bg-white flex items-center justify-center text-indigo-600 font-bold shadow-md flex-shrink-0">
                                    @if($foto)
                                        <img src="{{ $foto }}" alt="{{ $sek->name }}" class="w-full h-full object-cover" loading="lazy">
                                    @else
                                        <span class="text-sm">{{ strtoupper(substr($sek->name,0,1)) }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-white font-semibold text-sm leading-tight truncate">{{ $sek->name }}</p>
                                    <p class="text-white/80 text-xs leading-tight truncate">{{ $sek->title }}</p>
                                </div>
                            </div>
                            @empty
                            <p class="text-white/80 text-sm text-center py-2">Belum ada data.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Bendahara -->
                <div class="org-card w-full sm:w-auto flex-1 min-w-[240px] max-w-[320px]">
                    <div class="bg-gradient-to-br from-emerald-500 via-emerald-600 to-emerald-700 rounded-xl sm:rounded-2xl px-5 sm:px-6 py-4 sm:py-5 shadow-xl border border-emerald-400/30">
                        <p class="text-white font-bold text-sm sm:text-base mb-4 flex items-center gap-2">
                            <span>💰</span> BENDAHARA
                        </p>
                        <div class="grid grid-cols-1 gap-2.5">
                            @forelse($bendahara as $ben)
                            @php $foto = $ben->photo_path ?? null; @endphp
                            <div class="bg-white/15 backdrop-blur-sm rounded-lg px-3.5 py-2.5 flex items-center space-x-3 border border-white/20">
                                <div class="w-11 h-11 rounded-full overflow-hidden bg-white flex items-center justify-center text-emerald-600 font-bold shadow-md flex-shrink-0">
                                    @if($foto)
                                        <img src="{{ $foto }}" alt="{{ $ben->name }}" class="w-full h-full object-cover" loading="lazy">
                                    @else
                                        <span class="text-sm">{{ strtoupper(substr($ben->name,0,1)) }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-white font-semibold text-sm leading-tight truncate">{{ $ben->name }}</p>
                                    <p class="text-white/80 text-xs leading-tight truncate">{{ $ben->title }}</p>
                                </div>
                            </div>
                            @empty
                            <p class="text-white/80 text-sm text-center py-2">Belum ada data.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Audit -->
                <div class="org-card w-full sm:w-auto flex-1 min-w-[240px] max-w-[320px]">
                    <div class="bg-gradient-to-br from-red-500 via-red-600 to-red-700 rounded-xl sm:rounded-2xl px-5 sm:px-6 py-4 sm:py-5 shadow-xl border border-red-400/30">
                        <p class="text-white font-bold text-sm sm:text-base mb-4 flex items-center gap-2">
                            <span>🔍</span> AUDIT INTERNAL
                        </p>
                        <div class="grid grid-cols-1 gap-2.5">
                            @forelse($audit as $aud)
                            @php $foto = $aud->photo_path ?? null; @endphp
                            <div class="bg-white/15 backdrop-blur-sm rounded-lg px-3.5 py-2.5 flex items-center space-x-3 border border-white/20">
                                <div class="w-11 h-11 rounded-full overflow-hidden bg-white flex items-center justify-center text-red-600 font-bold shadow-md flex-shrink-0">
                                    @if($foto)
                                        <img src="{{ $foto }}" alt="{{ $aud->name }}" class="w-full h-full object-cover" loading="lazy">
                                    @else
                                        <span class="text-sm">{{ strtoupper(substr($aud->name,0,1)) }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-white font-semibold text-sm leading-tight truncate">{{ $aud->name }}</p>
                                    <p class="text-white/80 text-xs leading-tight truncate">{{ $aud->title }}</p>
                                </div>
                            </div>
                            @empty
                            <p class="text-white/80 text-sm text-center py-2">Belum ada data.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="connector-down h-10" data-aos="fade-down" data-aos-delay="450"></div>
            
            <!-- Level 6: Bidang-Bidang Header -->
            <div class="w-full mb-8" data-aos="fade-up" data-aos-delay="500">
                <div class="bg-gradient-to-r from-navy-800 via-navy-700 to-navy-800 text-white text-center py-4 sm:py-5 rounded-2xl font-bold text-lg sm:text-xl shadow-xl border border-navy-600/50">
                    <span class="text-2xl mr-2">📋</span> BIDANG-BIDANG
                </div>
            </div>
            
        </div>
        
        <!-- Bidang Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-7 mt-8" data-aos="fade-up" data-aos-delay="550">
            @foreach($bidangData as $key => $bid)
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg border-l-4 border-primary-500 p-5 sm:p-6 hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <span class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mr-3 text-xl">📁</span>
                    <h4 class="font-bold text-gray-900 text-base sm:text-lg leading-tight">{{ $bid['label'] }}</h4>
                </div>
                @if($bid['ketua'])
                <div class="bg-gradient-to-br from-primary-50 to-primary-100 rounded-lg p-3.5 sm:p-4 mb-3 border border-primary-200">
                    <p class="text-xs sm:text-sm text-primary-700 font-medium mb-1">{{ $bid['ketua']->title ?? 'Ketua' }}</p>
                    <p class="font-bold text-gray-900 text-sm sm:text-base">{{ $bid['ketua']->name }}</p>
                </div>
                @endif
                @if($bid['anggota'] && $bid['anggota']->count())
                <div class="bg-gray-50 rounded-lg p-3.5 sm:p-4 border border-gray-200">
                    <p class="text-xs sm:text-sm text-gray-600 font-semibold mb-2">Anggota</p>
                    <div class="text-gray-700 text-sm space-y-1.5">
                        @foreach($bid['anggota'] as $angg)
                        <p class="py-1 border-b border-gray-200 last:border-0">{{ $angg->name }}</p>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Dewan Penyantun Detail -->
<section class="py-12 sm:py-16 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8 sm:mb-10 text-center flex items-center justify-center">
            <span class="w-10 h-10 sm:w-12 sm:h-12 bg-secondary-200 rounded-xl flex items-center justify-center mr-3 text-xl sm:text-2xl">🏛️</span>
            Dewan Penyantun
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-5">
            @foreach($dewanPenyantun as $nama)
            <div class="bg-white rounded-xl p-4 text-center shadow-md hover:shadow-xl transition-all duration-300 border border-gray-200 hover:border-secondary-300 hover:-translate-y-1">
                <p class="text-gray-800 text-sm sm:text-base font-medium leading-relaxed">{{ $nama }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
