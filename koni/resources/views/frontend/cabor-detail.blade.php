@extends('layouts.frontend')

@section('title', $cabor->nama . ' - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
        <div class="flex items-center space-x-4 mb-4">
            <div class="w-16 h-16 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center">
                <span class="text-4xl">{{ $cabor->icon ?? '⚽' }}</span>
            </div>
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-white">{{ $cabor->nama }}</h1>
                @if($cabor->singkatan)
                <span class="inline-block px-3 py-1 bg-white/20 text-white text-sm rounded-full">{{ $cabor->singkatan }}</span>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-6 sm:gap-8 lg:gap-12">
            <div class="lg:col-span-2" data-aos="fade-right">
                @if($cabor->gambar)
                <img src="{{ asset('storage/' . $cabor->gambar) }}" alt="{{ $cabor->nama }}" class="w-full rounded-xl sm:rounded-2xl shadow-lg mb-6 sm:mb-8">
                @endif
                
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-3 sm:mb-4">Tentang {{ $cabor->nama }}</h2>
                <div class="prose prose-sm sm:prose-base max-w-none text-gray-600">
                    {!! $cabor->deskripsi ?? '<p>Informasi lebih lanjut tentang ' . $cabor->nama . ' akan segera tersedia.</p>' !!}
                </div>
            </div>
            
            <div data-aos="fade-left" class="lg:sticky lg:top-24 lg:self-start">
                <!-- Kepengurusan Card -->
                <div class="bg-gradient-to-br from-navy-800 to-navy-900 rounded-xl sm:rounded-2xl p-4 sm:p-6 mb-4 sm:mb-6">
                    <h3 class="text-base sm:text-lg font-bold text-white mb-4 sm:mb-6 flex items-center">
                        <span class="mr-2">👥</span> Kepengurusan
                    </h3>
                    
                    <div class="space-y-3 sm:space-y-4">
                        @if($cabor->ketua)
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <p class="text-xs sm:text-sm text-white/70">Ketua</p>
                            <p class="font-semibold text-white text-base sm:text-lg">{{ $cabor->ketua }}</p>
                        </div>
                        @endif
                        
                        @if($cabor->pelatih)
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <p class="text-xs sm:text-sm text-white/70">Pelatih 1</p>
                            <p class="font-semibold text-white text-base sm:text-lg">{{ $cabor->pelatih }}</p>
                        </div>
                        @endif
                        
                        @if($cabor->pelatih_2)
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <p class="text-xs sm:text-sm text-white/70">Pelatih 2</p>
                            <p class="font-semibold text-white text-base sm:text-lg">{{ $cabor->pelatih_2 }}</p>
                        </div>
                        @endif
                        
                        @if($cabor->pelatih_3)
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <p class="text-xs sm:text-sm text-white/70">Pelatih 3</p>
                            <p class="font-semibold text-white text-base sm:text-lg">{{ $cabor->pelatih_3 }}</p>
                        </div>
                        @endif
                        
                        @if($cabor->pelatih_4)
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <p class="text-xs sm:text-sm text-white/70">Pelatih 4</p>
                            <p class="font-semibold text-white text-base sm:text-lg">{{ $cabor->pelatih_4 }}</p>
                        </div>
                        @endif
                        
                        @if($cabor->asisten_pelatih)
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <p class="text-xs sm:text-sm text-white/70">Asisten Pelatih 1</p>
                            <p class="font-semibold text-white text-base sm:text-lg">{{ $cabor->asisten_pelatih }}</p>
                        </div>
                        @endif
                        
                        @if($cabor->asisten_pelatih_2)
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <p class="text-xs sm:text-sm text-white/70">Asisten Pelatih 2</p>
                            <p class="font-semibold text-white text-base sm:text-lg">{{ $cabor->asisten_pelatih_2 }}</p>
                        </div>
                        @endif
                        
                        @if($cabor->asisten_pelatih_3)
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <p class="text-xs sm:text-sm text-white/70">Asisten Pelatih 3</p>
                            <p class="font-semibold text-white text-base sm:text-lg">{{ $cabor->asisten_pelatih_3 }}</p>
                        </div>
                        @endif
                        
                        @if($cabor->asisten_pelatih_4)
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <p class="text-xs sm:text-sm text-white/70">Asisten Pelatih 4</p>
                            <p class="font-semibold text-white text-base sm:text-lg">{{ $cabor->asisten_pelatih_4 }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Informasi Latihan Card -->
                <div class="bg-gray-50 rounded-xl sm:rounded-2xl p-4 sm:p-6">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
                        <span class="mr-2">📋</span> Informasi Latihan
                    </h3>
                    
                    <div class="space-y-3 sm:space-y-4">
                        @if($cabor->lokasi_latihan)
                        <div class="flex items-start space-x-2 sm:space-x-3">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-sm sm:text-base">📍</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm text-gray-500">Tempat Latihan</p>
                                <p class="font-medium text-gray-900 text-sm sm:text-base break-words">{{ $cabor->lokasi_latihan }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @php
                            $hariJadwal = [
                                'Senin' => $cabor->jadwal_senin,
                                'Selasa' => $cabor->jadwal_selasa,
                                'Rabu' => $cabor->jadwal_rabu,
                                'Kamis' => $cabor->jadwal_kamis,
                                'Jumat' => $cabor->jadwal_jumat,
                                'Sabtu' => $cabor->jadwal_sabtu,
                                'Minggu' => $cabor->jadwal_minggu,
                            ];
                            $adaJadwal = collect($hariJadwal)->filter()->isNotEmpty();
                        @endphp
                        
                        @if($adaJadwal)
                        <div class="space-y-2">
                            <p class="text-xs sm:text-sm text-gray-500 mb-2 sm:mb-3">Jadwal Latihan</p>
                            @foreach($hariJadwal as $hari => $jam)
                                @if($jam)
                                <div class="flex items-center justify-between bg-white rounded-lg p-2 sm:p-3 border border-gray-200">
                                    <span class="font-medium text-gray-700 text-xs sm:text-sm">{{ $hari }}</span>
                                    <span class="font-semibold text-primary-600 text-xs sm:text-sm">{{ $jam }}</span>
                                </div>
                                @endif
                            @endforeach
                        </div>
                        @elseif($cabor->jadwal_latihan)
                        <div class="flex items-start space-x-2 sm:space-x-3">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-sm sm:text-base">📅</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm text-gray-500">Jadwal Latihan</p>
                                <p class="font-medium text-gray-900 text-sm sm:text-base break-words">{{ $cabor->jadwal_latihan }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($cabor->kontak)
                        <div class="flex items-start space-x-2 sm:space-x-3">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-accent-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-sm sm:text-base">📞</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm text-gray-500">Kontak</p>
                                <a href="tel:{{ $cabor->kontak }}" class="font-medium text-primary-600 hover:text-primary-700 text-sm sm:text-base break-all">{{ $cabor->kontak }}</a>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="mt-6 sm:mt-8 pt-4 sm:pt-6 border-t space-y-2 sm:space-y-3">
                        @if($cabor->kontak)
                        <a href="https://wa.me/62{{ ltrim($cabor->kontak, '0') }}" target="_blank" class="block w-full py-2.5 sm:py-3 px-4 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg sm:rounded-xl text-center transition flex items-center justify-center text-sm sm:text-base">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <span class="hidden sm:inline">Chat WhatsApp</span>
                            <span class="sm:hidden">WhatsApp</span>
                        </a>
                        @endif
                        <a href="{{ route('kontak') }}" class="block w-full py-2.5 sm:py-3 px-4 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg sm:rounded-xl text-center transition text-sm sm:text-base">
                            Hubungi Sekretariat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

