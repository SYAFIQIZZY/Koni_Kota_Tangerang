@extends('layouts.frontend')

@section('title', 'Kontak - KONI Kota Tangerang')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Kontak Kami</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Hubungi kami untuk informasi lebih lanjut tentang kegiatan KONI Kota Tangerang</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16">
            <!-- Contact Info -->
            <div data-aos="fade-right">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-6 sm:mb-8">Informasi Kontak</h2>
                
                <div class="space-y-4 sm:space-y-6">
                    <div class="card-hover flex items-start space-x-3 sm:space-x-4 p-3 sm:p-4 rounded-lg sm:rounded-xl hover:bg-gray-50 transition">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-primary-100 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-xl sm:text-2xl">📍</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 mb-1 text-sm sm:text-base">Alamat</h3>
                            <p class="text-gray-600 leading-relaxed text-sm sm:text-base break-words">Jl. Taman Makam Pahlawan Taruna No.72, RT.001/RW.002, Sukaasih, Kec. Tangerang, Kota Tangerang, Banten 15111</p>
                        </div>
                    </div>
                    
                    <div class="card-hover flex items-start space-x-3 sm:space-x-4 p-3 sm:p-4 rounded-lg sm:rounded-xl hover:bg-gray-50 transition">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-green-100 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-xl sm:text-2xl">📞</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 mb-1 text-sm sm:text-base">Telepon / WhatsApp</h3>
                            <a href="tel:+6287808903993" class="text-gray-600 hover:text-primary-600 transition text-sm sm:text-base break-all">+62 878-0890-3993</a>
                        </div>
                    </div>
                    
                    <div class="card-hover flex items-start space-x-3 sm:space-x-4 p-3 sm:p-4 rounded-lg sm:rounded-xl hover:bg-gray-50 transition">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-purple-100 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-xl sm:text-2xl">✉️</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 mb-1 text-sm sm:text-base">Email</h3>
                            <a href="mailto:konikotatangerang7@gmail.com" class="text-gray-600 hover:text-primary-600 transition text-sm sm:text-base break-all">konikotatangerang7@gmail.com</a>
                        </div>
                    </div>
                    
                    <div class="card-hover flex items-start space-x-3 sm:space-x-4 p-3 sm:p-4 rounded-lg sm:rounded-xl hover:bg-gray-50 transition">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-secondary-100 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-xl sm:text-2xl">⏰</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 mb-1 text-sm sm:text-base">Jam Operasional</h3>
                            <p class="text-gray-600 text-sm sm:text-base">Senin - Jumat: 08:00 - 16:00 WIB</p>
                            <p class="text-gray-600 text-sm sm:text-base">Sabtu - Minggu: Tutup</p>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="mt-8 sm:mt-10">
                    <h3 class="font-semibold text-gray-900 mb-3 sm:mb-4 text-sm sm:text-base">Ikuti Kami</h3>
                    <div class="flex flex-wrap gap-3 sm:gap-4">
                        <a href="#" class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                            <span class="text-lg sm:text-xl">📘</span>
                        </a>
                        <a href="#" class="w-10 h-10 sm:w-12 sm:h-12 bg-pink-500 text-white rounded-full flex items-center justify-center hover:bg-pink-600 transition">
                            <span class="text-lg sm:text-xl">📸</span>
                        </a>
                        <a href="#" class="w-10 h-10 sm:w-12 sm:h-12 bg-sky-500 text-white rounded-full flex items-center justify-center hover:bg-sky-600 transition">
                            <span class="text-lg sm:text-xl">🐦</span>
                        </a>
                        <a href="#" class="w-10 h-10 sm:w-12 sm:h-12 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition">
                            <span class="text-lg sm:text-xl">▶️</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div data-aos="fade-left">
                <div class="bg-gray-50 rounded-xl sm:rounded-2xl p-5 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-4 sm:mb-6">Kirim Pesan</h2>
                    
                    <form action="#" method="POST" class="space-y-4 sm:space-y-6">
                        @csrf
                        <div>
                            <label class="block text-gray-700 font-medium mb-2 text-sm sm:text-base">Nama Lengkap</label>
                            <input type="text" name="nama" class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition text-sm sm:text-base" placeholder="Masukkan nama lengkap" required>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-2 text-sm sm:text-base">Email</label>
                            <input type="email" name="email" class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition text-sm sm:text-base" placeholder="Masukkan email" required>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-2 text-sm sm:text-base">Subjek</label>
                            <input type="text" name="subjek" class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition text-sm sm:text-base" placeholder="Subjek pesan" required>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-2 text-sm sm:text-base">Pesan</label>
                            <textarea name="pesan" rows="5" class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition resize-none text-sm sm:text-base" placeholder="Tulis pesan Anda..." required></textarea>
                        </div>
                        
                        <button type="submit" class="w-full px-6 sm:px-8 py-3 sm:py-4 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg sm:rounded-xl transition text-sm sm:text-base">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-6 sm:mb-8 text-center" data-aos="fade-up">Lokasi Kami</h2>
        <div class="rounded-xl sm:rounded-2xl overflow-hidden shadow-lg" data-aos="fade-up">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31733.333016374865!2d106.59455738476561!3d-6.17536569128808!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f90515f318a9%3A0x146d0885313501e5!2sKONI%20Kota%20Tangerang!5e0!3m2!1sid!2sid!4v1764871014721!5m2!1sid!2sid" 
                width="100%" 
                height="300" 
                class="sm:h-[400px] lg:h-[450px]"
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<!-- WhatsApp CTA -->
<section class="py-12 sm:py-16 bg-green-500">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h2 class="text-2xl sm:text-3xl font-bold text-white mb-3 sm:mb-4">Butuh Respon Cepat?</h2>
        <p class="text-white/90 mb-6 sm:mb-8 text-sm sm:text-base">Hubungi kami langsung melalui WhatsApp untuk mendapatkan respon lebih cepat</p>
        <a href="https://wa.me/6287808903993" target="_blank" class="inline-flex items-center px-6 sm:px-8 py-3 sm:py-4 bg-white text-green-600 font-semibold rounded-xl hover:bg-gray-100 transition shadow-lg text-sm sm:text-base">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            Hubungi via WhatsApp
        </a>
    </div>
</section>
@endsection

