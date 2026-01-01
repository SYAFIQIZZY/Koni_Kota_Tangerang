<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Berita;
use App\Models\Cabor;
use App\Models\Event;
use App\Models\Pengumuman;
use App\Models\StrukturPosition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(StrukturPositionSeeder::class);

        // Create Admin User
        User::create([
            'name' => 'Admin KONI',
            'email' => 'admin@koni.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // =============================================
        // CABANG OLAHRAGA PERMAINAN (16 Cabor)
        // =============================================
        $caborPermainan = [
            ['nama' => 'Bola Basket', 'singkatan' => 'PERBASI', 'icon' => '🏀', 'ketua' => 'H. Ahmad Sudirman', 'pelatih' => 'Rony Gunawan', 'asisten_pelatih' => 'Deni Pratama', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Senin, Rabu, Jumat (16:00-18:00)', 'kontak' => '081234567001'],
            ['nama' => 'Bola Voli', 'singkatan' => 'PBVSI', 'icon' => '🏐', 'ketua' => 'Ir. Bambang Hermanto', 'pelatih' => 'Siti Rahayu', 'asisten_pelatih' => 'Agus Setiawan', 'lokasi_latihan' => 'GOR Ciledug', 'jadwal_latihan' => 'Selasa, Kamis, Sabtu (15:00-17:00)', 'kontak' => '081234567002'],
            ['nama' => 'Bola Tangan', 'singkatan' => 'ABTI', 'icon' => '🤾', 'ketua' => 'Drs. Hendra Wijaya', 'pelatih' => 'Eko Prasetyo', 'asisten_pelatih' => 'Rina Susanti', 'lokasi_latihan' => 'Lapangan Benteng', 'jadwal_latihan' => 'Senin, Rabu (15:00-17:00)', 'kontak' => '081234567003'],
            ['nama' => 'Bulu Tangkis', 'singkatan' => 'PBSI', 'icon' => '🏸', 'ketua' => 'H. Surya Atmaja', 'pelatih' => 'Liem Swie King Jr.', 'asisten_pelatih' => 'Maya Indrawati', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Setiap Hari (06:00-08:00, 16:00-18:00)', 'kontak' => '081234567004'],
            ['nama' => 'Cricket', 'singkatan' => 'PCI', 'icon' => '🏏', 'ketua' => 'Robert Tanujaya', 'pelatih' => 'Vijay Kumar', 'asisten_pelatih' => 'Arjun Singh', 'lokasi_latihan' => 'Lapangan Cimone', 'jadwal_latihan' => 'Sabtu, Minggu (07:00-10:00)', 'kontak' => '081234567005'],
            ['nama' => 'Hoki', 'singkatan' => 'FHI', 'icon' => '🏑', 'ketua' => 'Ir. Teguh Santoso', 'pelatih' => 'Rajesh Patel', 'asisten_pelatih' => 'Ahmad Fauzi', 'lokasi_latihan' => 'Lapangan Hoki Tangerang', 'jadwal_latihan' => 'Selasa, Kamis, Sabtu (15:00-17:00)', 'kontak' => '081234567006'],
            ['nama' => 'Sepak Bola', 'singkatan' => 'PSSI', 'icon' => '⚽', 'ketua' => 'H. Mochtar Sarman', 'pelatih' => 'Widodo C. Putro', 'asisten_pelatih' => 'Kurniawan Dwi Yulianto', 'lokasi_latihan' => 'Stadion Benteng Tangerang', 'jadwal_latihan' => 'Senin-Jumat (15:00-17:00)', 'kontak' => '081234567007'],
            ['nama' => 'Futsal', 'singkatan' => 'FFI', 'icon' => '⚽', 'ketua' => 'Andi Prasetyo', 'pelatih' => 'Firman Utina', 'asisten_pelatih' => 'Riko Simanjuntak', 'lokasi_latihan' => 'GOR Ciledug', 'jadwal_latihan' => 'Senin, Rabu, Jumat (18:00-20:00)', 'kontak' => '081234567008'],
            ['nama' => 'Sepak Takraw', 'singkatan' => 'PSTI', 'icon' => '🥎', 'ketua' => 'H. Abdul Rahman', 'pelatih' => 'Suparman', 'asisten_pelatih' => 'Hendri Kusuma', 'lokasi_latihan' => 'Lapangan Benteng', 'jadwal_latihan' => 'Selasa, Kamis (15:00-17:00)', 'kontak' => '081234567009'],
            ['nama' => 'Softball', 'singkatan' => 'PERBASASI', 'icon' => '🥎', 'ketua' => 'Drg. Linda Kartini', 'pelatih' => 'John Smith', 'asisten_pelatih' => 'Sarah Johnson', 'lokasi_latihan' => 'Lapangan Softball Tangerang', 'jadwal_latihan' => 'Sabtu, Minggu (07:00-10:00)', 'kontak' => '081234567010'],
            ['nama' => 'Squash', 'singkatan' => 'SI', 'icon' => '🎾', 'ketua' => 'Ir. Richard Lim', 'pelatih' => 'David Chen', 'asisten_pelatih' => 'Michael Tan', 'lokasi_latihan' => 'Squash Center Tangerang', 'jadwal_latihan' => 'Senin, Rabu, Jumat (17:00-19:00)', 'kontak' => '081234567011'],
            ['nama' => 'Tenis Meja', 'singkatan' => 'PTMSI', 'icon' => '🏓', 'ketua' => 'H. Susilo Bambang', 'pelatih' => 'Wang Wei', 'asisten_pelatih' => 'Li Ming', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Setiap Hari (16:00-18:00)', 'kontak' => '081234567012'],
            ['nama' => 'E-Sport', 'singkatan' => 'ESI', 'icon' => '🎮', 'ketua' => 'Kevin Sanjaya', 'pelatih' => 'Jess No Limit', 'asisten_pelatih' => 'RRQ Lemon', 'lokasi_latihan' => 'E-Sport Arena Tangerang', 'jadwal_latihan' => 'Setiap Hari (14:00-20:00)', 'kontak' => '081234567013'],
            ['nama' => 'Floorball', 'singkatan' => 'AFI', 'icon' => '🏒', 'ketua' => 'Drs. Budi Hartono', 'pelatih' => 'Erik Lindqvist', 'asisten_pelatih' => 'Annika Svensson', 'lokasi_latihan' => 'GOR Ciledug', 'jadwal_latihan' => 'Selasa, Kamis (17:00-19:00)', 'kontak' => '081234567014'],
            ['nama' => 'Rugby', 'singkatan' => 'PRUI', 'icon' => '🏉', 'ketua' => 'James Wilson', 'pelatih' => 'Mark Thompson', 'asisten_pelatih' => 'Daniel Brown', 'lokasi_latihan' => 'Lapangan Benteng', 'jadwal_latihan' => 'Sabtu, Minggu (06:00-09:00)', 'kontak' => '081234567015'],
            ['nama' => 'Tenis Lapangan', 'singkatan' => 'PELTI', 'icon' => '🎾', 'ketua' => 'H. Agung Firman Sampurna', 'pelatih' => 'Yayuk Basuki', 'asisten_pelatih' => 'Suwandi', 'lokasi_latihan' => 'Lapangan Tenis Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (06:00-08:00, 16:00-18:00)', 'kontak' => '081234567016'],
        ];

        foreach ($caborPermainan as $cabor) {
            Cabor::create(array_merge($cabor, [
                'kategori' => 'permainan',
                'is_active' => true,
                'is_unggulan' => in_array($cabor['nama'], ['Sepak Bola', 'Bulu Tangkis', 'Bola Basket']),
            ]));
        }

        // =============================================
        // CABANG OLAHRAGA TERUKUR (16 Cabor)
        // =============================================
        $caborTerukur = [
            ['nama' => 'Aerosport', 'singkatan' => 'FASI', 'icon' => '🪂', 'ketua' => 'Mayor (Purn) Hadi Tjahjanto', 'pelatih' => 'Kol. Agus Surya', 'asisten_pelatih' => 'Kapt. Rudi Hartono', 'lokasi_latihan' => 'Bandara Budiarto', 'jadwal_latihan' => 'Sabtu, Minggu (06:00-12:00)', 'kontak' => '081234567017'],
            ['nama' => 'Angkat Berat', 'singkatan' => 'PABERSI', 'icon' => '🏋️', 'ketua' => 'Ir. Taufik Hidayat', 'pelatih' => 'Eko Yuli Irawan', 'asisten_pelatih' => 'Sriwahyuni Agustiani', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (05:00-07:00, 15:00-17:00)', 'kontak' => '081234567018'],
            ['nama' => 'Angkat Besi', 'singkatan' => 'PABSI', 'icon' => '🏋️', 'ketua' => 'H. Muhammad Husni', 'pelatih' => 'Triyatno', 'asisten_pelatih' => 'Windy Cantika', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (05:00-07:00, 15:00-17:00)', 'kontak' => '081234567019'],
            ['nama' => 'Atletik', 'singkatan' => 'PASI', 'icon' => '🏃', 'ketua' => 'Bob Hasan', 'pelatih' => 'Eni Nuraeni', 'asisten_pelatih' => 'Suryo Agung Wibowo', 'lokasi_latihan' => 'Stadion Benteng Tangerang', 'jadwal_latihan' => 'Setiap Hari (05:00-07:00, 15:00-17:00)', 'kontak' => '081234567020'],
            ['nama' => 'Arung Jeram', 'singkatan' => 'FAJI', 'icon' => '🚣', 'ketua' => 'Drs. Parlin Siagian', 'pelatih' => 'Hendro Susanto', 'asisten_pelatih' => 'Adi Nugroho', 'lokasi_latihan' => 'Sungai Cisadane', 'jadwal_latihan' => 'Sabtu, Minggu (07:00-12:00)', 'kontak' => '081234567021'],
            ['nama' => 'Balap Sepeda', 'singkatan' => 'ISSI', 'icon' => '🚴', 'ketua' => 'Raja Sapta Oktohari', 'pelatih' => 'M. Fadli', 'asisten_pelatih' => 'Crismonita Dwi', 'lokasi_latihan' => 'Velodrome Tangerang', 'jadwal_latihan' => 'Setiap Hari (05:00-07:00)', 'kontak' => '081234567022'],
            ['nama' => 'Balap Motor', 'singkatan' => 'IMI', 'icon' => '🏍️', 'ketua' => 'Bambang Soesatyo', 'pelatih' => 'Doni Tata Pradita', 'asisten_pelatih' => 'Gerry Salim', 'lokasi_latihan' => 'Sirkuit Tangerang', 'jadwal_latihan' => 'Sabtu, Minggu (08:00-12:00)', 'kontak' => '081234567023'],
            ['nama' => 'Binaraga', 'singkatan' => 'PBFI', 'icon' => '💪', 'ketua' => 'Ir. Hary Tanoesoedibjo', 'pelatih' => 'Ade Rai', 'asisten_pelatih' => 'Kevin Ariyanto', 'lokasi_latihan' => 'Fitness Center Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (06:00-08:00, 17:00-20:00)', 'kontak' => '081234567024'],
            ['nama' => 'Dayung', 'singkatan' => 'PODSI', 'icon' => '🚣', 'ketua' => 'Laksamana (Purn) Slamet Soebijanto', 'pelatih' => 'Dewi Yuliawati', 'asisten_pelatih' => 'Ronal Martinus', 'lokasi_latihan' => 'Situ Cipondoh', 'jadwal_latihan' => 'Senin-Sabtu (05:00-07:00)', 'kontak' => '081234567025'],
            ['nama' => 'Drumband', 'singkatan' => 'PDBI', 'icon' => '🥁', 'ketua' => 'Prof. Dr. Sudirman', 'pelatih' => 'Hendri Lamiri', 'asisten_pelatih' => 'Yudi Kristanto', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Selasa, Kamis, Sabtu (14:00-17:00)', 'kontak' => '081234567026'],
            ['nama' => 'Panjat Tebing', 'singkatan' => 'FPTI', 'icon' => '🧗', 'ketua' => 'Yenny Wahid', 'pelatih' => 'Aries Susanti Rahayu', 'asisten_pelatih' => 'Veddriq Leonardo', 'lokasi_latihan' => 'Wall Climbing Tangerang', 'jadwal_latihan' => 'Senin-Jumat (15:00-18:00)', 'kontak' => '081234567027'],
            ['nama' => 'Akuatik', 'singkatan' => 'AI', 'icon' => '🏊', 'ketua' => 'Anindya Bakrie', 'pelatih' => 'Albert Sutanto', 'asisten_pelatih' => 'Siman Sudartawa', 'lokasi_latihan' => 'Kolam Renang Tangerang', 'jadwal_latihan' => 'Setiap Hari (05:00-07:00, 15:00-17:00)', 'kontak' => '081234567028'],
            ['nama' => 'Senam', 'singkatan' => 'PERSANI', 'icon' => '🤸', 'ketua' => 'Hj. Mutiara Annisa', 'pelatih' => 'Lusia Anggraeni', 'asisten_pelatih' => 'Rifda Irfanaluthfi', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (14:00-17:00)', 'kontak' => '081234567029'],
            ['nama' => 'Sepatu Roda', 'singkatan' => 'PORSEROSI', 'icon' => '⛸️', 'ketua' => 'Ir. Farhan Prasetyo', 'pelatih' => 'Jason Lim', 'asisten_pelatih' => 'Monica Tanjung', 'lokasi_latihan' => 'Arena Sepatu Roda Tangerang', 'jadwal_latihan' => 'Selasa, Kamis, Sabtu (15:00-17:00)', 'kontak' => '081234567030'],
            ['nama' => 'Layar', 'singkatan' => 'PORLASI', 'icon' => '⛵', 'ketua' => 'Laksamana (Purn) Tedjo Edhy', 'pelatih' => 'Angga Adriawan', 'asisten_pelatih' => 'Dewi Mayangsari', 'lokasi_latihan' => 'Pantai Tangerang', 'jadwal_latihan' => 'Sabtu, Minggu (06:00-12:00)', 'kontak' => '081234567031'],
            ['nama' => 'Selancar Ombak', 'singkatan' => 'PSOI', 'icon' => '🏄', 'ketua' => 'Rio Waida', 'pelatih' => 'Dede Suryana', 'asisten_pelatih' => 'Oney Anwar', 'lokasi_latihan' => 'Pantai Anyer (Latihan)', 'jadwal_latihan' => 'Sabtu, Minggu (06:00-11:00)', 'kontak' => '081234567032'],
        ];

        foreach ($caborTerukur as $cabor) {
            Cabor::create(array_merge($cabor, [
                'kategori' => 'terukur',
                'is_active' => true,
                'is_unggulan' => in_array($cabor['nama'], ['Atletik', 'Akuatik', 'Balap Sepeda']),
            ]));
        }

        // =============================================
        // CABANG OLAHRAGA BELADIRI (16 Cabor)
        // =============================================
        $caborBeladiri = [
            ['nama' => 'Anggar', 'singkatan' => 'IKASI', 'icon' => '🤺', 'ketua' => 'Dr. Wira Subiakto', 'pelatih' => 'Ferry Nainggolan', 'asisten_pelatih' => 'Yolanda Sinaga', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Senin, Rabu, Jumat (15:00-17:00)', 'kontak' => '081234567033'],
            ['nama' => 'Gulat', 'singkatan' => 'PGSI', 'icon' => '🤼', 'ketua' => 'H. Harto Susanto', 'pelatih' => 'Tarigan Simanjuntak', 'asisten_pelatih' => 'Mario Orlando', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Senin-Jumat (15:00-17:00)', 'kontak' => '081234567034'],
            ['nama' => 'Judo', 'singkatan' => 'PJSI', 'icon' => '🥋', 'ketua' => 'Prof. Dr. Wahyuni', 'pelatih' => 'Candra Wijaya', 'asisten_pelatih' => 'Devi Safitri', 'lokasi_latihan' => 'Dojo Tangerang', 'jadwal_latihan' => 'Senin, Rabu, Jumat (16:00-18:00)', 'kontak' => '081234567035'],
            ['nama' => 'Karate', 'singkatan' => 'FORKI', 'icon' => '🥋', 'ketua' => 'H. Lukman Hakim', 'pelatih' => 'Sandy Firmansyah', 'asisten_pelatih' => 'Cok Istri Agung', 'lokasi_latihan' => 'Dojo Karate Tangerang', 'jadwal_latihan' => 'Selasa, Kamis, Sabtu (16:00-18:00)', 'kontak' => '081234567036'],
            ['nama' => 'Kempo', 'singkatan' => 'PERKEMI', 'icon' => '🥋', 'ketua' => 'Drs. Gatot Prasetyo', 'pelatih' => 'Henky Sugiarto', 'asisten_pelatih' => 'Nelly Kristiani', 'lokasi_latihan' => 'Dojo Kempo Tangerang', 'jadwal_latihan' => 'Senin, Rabu, Jumat (17:00-19:00)', 'kontak' => '081234567037'],
            ['nama' => 'Kick Boxing', 'singkatan' => 'KBI', 'icon' => '🥊', 'ketua' => 'Anton Subiantoro', 'pelatih' => 'Abraham Yeshua', 'asisten_pelatih' => 'Dimas Prasetyo', 'lokasi_latihan' => 'Sasana Kick Boxing Tangerang', 'jadwal_latihan' => 'Senin-Jumat (17:00-19:00)', 'kontak' => '081234567038'],
            ['nama' => 'Muaythai', 'singkatan' => 'MI', 'icon' => '🥊', 'ketua' => 'Brigjen (Purn) Andi Wijaya', 'pelatih' => 'Pratu Anjas', 'asisten_pelatih' => 'Tiffany Theodoris', 'lokasi_latihan' => 'Sasana Muaythai Tangerang', 'jadwal_latihan' => 'Senin-Jumat (17:00-19:00)', 'kontak' => '081234567039'],
            ['nama' => 'Pencak Silat', 'singkatan' => 'IPSI', 'icon' => '🥋', 'ketua' => 'Prabowo Subianto', 'pelatih' => 'Johansyah Lubis', 'asisten_pelatih' => 'Iqbal Candra', 'lokasi_latihan' => 'Padepokan Silat Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (16:00-18:00)', 'kontak' => '081234567040'],
            ['nama' => 'Taekwondo', 'singkatan' => 'TI', 'icon' => '🥋', 'ketua' => 'Letjen (Purn) Suharto', 'pelatih' => 'Ahmad Zigi Zaresta', 'asisten_pelatih' => 'Defia Rosmaniar', 'lokasi_latihan' => 'Dojang Taekwondo Tangerang', 'jadwal_latihan' => 'Selasa, Kamis, Sabtu (16:00-18:00)', 'kontak' => '081234567041'],
            ['nama' => 'Tarung Derajat', 'singkatan' => 'KODRAT', 'icon' => '🥊', 'ketua' => 'AA Boxer', 'pelatih' => 'Hendra Wijaya', 'asisten_pelatih' => 'Rizky Aditya', 'lokasi_latihan' => 'Sasana Tarung Derajat Tangerang', 'jadwal_latihan' => 'Senin, Rabu, Jumat (17:00-19:00)', 'kontak' => '081234567042'],
            ['nama' => 'Tinju', 'singkatan' => 'PERTINA', 'icon' => '🥊', 'ketua' => 'Dr. Munarman', 'pelatih' => 'Chris John', 'asisten_pelatih' => 'Daud Yordan', 'lokasi_latihan' => 'Sasana Tinju Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (06:00-08:00, 16:00-18:00)', 'kontak' => '081234567043'],
            ['nama' => 'Wushu', 'singkatan' => 'WI', 'icon' => '🥋', 'ketua' => 'Airlangga Hartarto', 'pelatih' => 'Lindswell Kwok', 'asisten_pelatih' => 'Edgar Xavier', 'lokasi_latihan' => 'Gedung Wushu Tangerang', 'jadwal_latihan' => 'Senin-Jumat (15:00-17:00)', 'kontak' => '081234567044'],
            ['nama' => 'Mixed Martial Arts', 'singkatan' => 'MMA', 'icon' => '🥊', 'ketua' => 'Chatri Sityodtong', 'pelatih' => 'Stefer Rahardian', 'asisten_pelatih' => 'Jeka Saragih', 'lokasi_latihan' => 'MMA Gym Tangerang', 'jadwal_latihan' => 'Senin-Jumat (18:00-20:00)', 'kontak' => '081234567045'],
            ['nama' => 'Jujitsu', 'singkatan' => 'PBJI', 'icon' => '🥋', 'ketua' => 'Ir. Supardi', 'pelatih' => 'Simone Cicero', 'asisten_pelatih' => 'Yudha Prakasa', 'lokasi_latihan' => 'Dojo Jujitsu Tangerang', 'jadwal_latihan' => 'Selasa, Kamis, Sabtu (17:00-19:00)', 'kontak' => '081234567046'],
            ['nama' => 'Kurash', 'singkatan' => 'PERKUSHI', 'icon' => '🤼', 'ketua' => 'H. Mansyur Hidayat', 'pelatih' => 'Rustam Yusupov', 'asisten_pelatih' => 'Ahmad Kurniawan', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Senin, Rabu, Jumat (16:00-18:00)', 'kontak' => '081234567047'],
            ['nama' => 'Sambo', 'singkatan' => 'PERSAMBI', 'icon' => '🥋', 'ketua' => 'Viktor Petrov', 'pelatih' => 'Dmitry Ivanov', 'asisten_pelatih' => 'Sergei Volkov', 'lokasi_latihan' => 'GOR Dimyati Tangerang', 'jadwal_latihan' => 'Selasa, Kamis (17:00-19:00)', 'kontak' => '081234567048'],
        ];

        foreach ($caborBeladiri as $cabor) {
            Cabor::create(array_merge($cabor, [
                'kategori' => 'beladiri',
                'is_active' => true,
                'is_unggulan' => in_array($cabor['nama'], ['Pencak Silat', 'Karate', 'Taekwondo']),
            ]));
        }

        // =============================================
        // CABANG OLAHRAGA KONSENTRASI (10 Cabor)
        // =============================================
        $caborKonsentrasi = [
            ['nama' => 'Biliar', 'singkatan' => 'POBSI', 'icon' => '🎱', 'ketua' => 'Dr. Haryadi Baskoro', 'pelatih' => 'Irwanto Tan', 'asisten_pelatih' => 'Ricky Yang', 'lokasi_latihan' => 'Biliar Center Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (14:00-20:00)', 'kontak' => '081234567049'],
            ['nama' => 'Bridge', 'singkatan' => 'GABSI', 'icon' => '🃏', 'ketua' => 'Prof. Bambang Hermanto', 'pelatih' => 'Michael Wibowo', 'asisten_pelatih' => 'Henky Lasut', 'lokasi_latihan' => 'Klub Bridge Tangerang', 'jadwal_latihan' => 'Rabu, Sabtu (13:00-17:00)', 'kontak' => '081234567050'],
            ['nama' => 'Catur', 'singkatan' => 'PERCASI', 'icon' => '♟️', 'ketua' => 'Utut Adianto', 'pelatih' => 'Susanto Megaranto', 'asisten_pelatih' => 'Irene Kharisma', 'lokasi_latihan' => 'Klub Catur Tangerang', 'jadwal_latihan' => 'Senin-Jumat (14:00-18:00)', 'kontak' => '081234567051'],
            ['nama' => 'Gateball', 'singkatan' => 'PERGATSI', 'icon' => '🏌️', 'ketua' => 'Hj. Siti Aminah', 'pelatih' => 'Sukamto', 'asisten_pelatih' => 'Sumiati', 'lokasi_latihan' => 'Lapangan Gateball Tangerang', 'jadwal_latihan' => 'Selasa, Kamis, Sabtu (06:00-09:00)', 'kontak' => '081234567052'],
            ['nama' => 'Menembak', 'singkatan' => 'PERBAKIN', 'icon' => '🎯', 'ketua' => 'Mayjen (Purn) Edy Rahmayadi', 'pelatih' => 'Vidya Rafika', 'asisten_pelatih' => 'Fitriani Ayu', 'lokasi_latihan' => 'Lapangan Tembak Tangerang', 'jadwal_latihan' => 'Senin, Rabu, Jumat (08:00-12:00)', 'kontak' => '081234567053'],
            ['nama' => 'Panahan', 'singkatan' => 'PERPANI', 'icon' => '🏹', 'ketua' => 'Hj. Trimedya Panjaitan', 'pelatih' => 'Riau Ega Agatha', 'asisten_pelatih' => 'Diananda Choirunisa', 'lokasi_latihan' => 'Lapangan Panahan Tangerang', 'jadwal_latihan' => 'Senin-Jumat (15:00-17:00)', 'kontak' => '081234567054'],
            ['nama' => 'Petanque', 'singkatan' => 'FOPI', 'icon' => '🥎', 'ketua' => 'Ir. Wawan Setiawan', 'pelatih' => 'Ari Fadel', 'asisten_pelatih' => 'Rani Pratiwi', 'lokasi_latihan' => 'Lapangan Petanque Tangerang', 'jadwal_latihan' => 'Selasa, Kamis, Sabtu (15:00-17:00)', 'kontak' => '081234567055'],
            ['nama' => 'Golf', 'singkatan' => 'PGI', 'icon' => '⛳', 'ketua' => 'Jusuf Kalla', 'pelatih' => 'Naraajie Ramadhan', 'asisten_pelatih' => 'Alyaa Abdulghany', 'lokasi_latihan' => 'Golf Course Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (06:00-10:00)', 'kontak' => '081234567056'],
            ['nama' => 'Woodball', 'singkatan' => 'IWBA', 'icon' => '🏌️', 'ketua' => 'Drs. Heru Pramono', 'pelatih' => 'Agung Prasetyo', 'asisten_pelatih' => 'Dewi Maharani', 'lokasi_latihan' => 'Lapangan Woodball Tangerang', 'jadwal_latihan' => 'Sabtu, Minggu (07:00-10:00)', 'kontak' => '081234567057'],
            ['nama' => 'Bowling', 'singkatan' => 'PBI', 'icon' => '🎳', 'ketua' => 'Ir. Hartono Widjaja', 'pelatih' => 'Ryan Lalisang', 'asisten_pelatih' => 'Sharon Limanseto', 'lokasi_latihan' => 'Bowling Center Tangerang', 'jadwal_latihan' => 'Senin-Sabtu (14:00-18:00)', 'kontak' => '081234567058'],
        ];

        foreach ($caborKonsentrasi as $cabor) {
            Cabor::create(array_merge($cabor, [
                'kategori' => 'konsentrasi',
                'is_active' => true,
                'is_unggulan' => in_array($cabor['nama'], ['Catur', 'Panahan']),
            ]));
        }

        // =============================================
        // BADAN FUNGSIONAL (3)
        // =============================================
        $badanFungsional = [
            ['nama' => 'BAPOPSI', 'singkatan' => 'BAPOPSI', 'icon' => '🏛️', 'deskripsi' => 'Badan Pembina Olahraga Pelajar Seluruh Indonesia', 'ketua' => 'Prof. Dr. Muhadjir Effendy', 'pelatih' => '-', 'asisten_pelatih' => '-', 'lokasi_latihan' => 'Kantor BAPOPSI Tangerang', 'jadwal_latihan' => '-', 'kontak' => '081234567059'],
            ['nama' => 'SIWO', 'singkatan' => 'SIWO', 'icon' => '🏛️', 'deskripsi' => 'Serikat Insan Olahraga Wartawan', 'ketua' => 'Gatot S. Dewa Broto', 'pelatih' => '-', 'asisten_pelatih' => '-', 'lokasi_latihan' => 'Kantor PWI Tangerang', 'jadwal_latihan' => '-', 'kontak' => '081234567060'],
            ['nama' => 'PERWOSI', 'singkatan' => 'PERWOSI', 'icon' => '🏛️', 'deskripsi' => 'Persatuan Wanita Olahraga Seluruh Indonesia', 'ketua' => 'Hj. Tri Tito Karnavian', 'pelatih' => '-', 'asisten_pelatih' => '-', 'lokasi_latihan' => 'Kantor PERWOSI Tangerang', 'jadwal_latihan' => '-', 'kontak' => '081234567061'],
        ];

        foreach ($badanFungsional as $badan) {
            Cabor::create(array_merge($badan, [
                'kategori' => 'fungsional',
                'is_active' => true,
                'is_unggulan' => false,
            ]));
        }

        // =============================================
        // BERITA
        // =============================================
        $beritas = [
            [
                'judul' => 'Atlet Tangerang Raih Medali Emas di PON',
                'kategori' => 'prestasi',
                'ringkasan' => 'Atlet cabang atletik Kota Tangerang berhasil meraih medali emas dalam kompetisi lari 100 meter putra di PON XXI.',
                'konten' => '<p>Kota Tangerang kembali mengukir prestasi gemilang di ajang Pekan Olahraga Nasional (PON) XXI. Atlet cabang atletik, Muhammad Rizki, berhasil meraih medali emas dalam nomor lari 100 meter putra.</p><p>Pencapaian ini merupakan hasil dari pembinaan intensif yang dilakukan KONI Kota Tangerang selama dua tahun terakhir. Dengan dukungan fasilitas latihan yang memadai dan pelatih bersertifikat internasional, para atlet binaan KONI terus menunjukkan peningkatan performa.</p><p>"Ini adalah buah dari kerja keras dan dedikasi seluruh tim. Kami akan terus berupaya mengharumkan nama Kota Tangerang di kancah nasional maupun internasional," ujar Ketua KONI Kota Tangerang.</p>',
                'is_published' => true,
            ],
            [
                'judul' => 'Pembukaan Turnamen Piala Walikota 2025',
                'kategori' => 'event',
                'ringkasan' => 'KONI Kota Tangerang menggelar turnamen sepak bola tingkat kota dengan 32 tim peserta dari berbagai kecamatan.',
                'konten' => '<p>KONI Kota Tangerang resmi membuka Turnamen Sepak Bola Piala Walikota 2025. Turnamen ini diikuti oleh 32 tim dari seluruh kecamatan di Kota Tangerang.</p><p>Acara pembukaan berlangsung meriah di Stadion Benteng Tangerang dengan dihadiri oleh Walikota Tangerang, Ketua DPRD, dan berbagai pejabat daerah lainnya.</p><p>Turnamen ini merupakan ajang pencarian bakat pemain muda yang berpotensi untuk dibina menjadi atlet profesional.</p>',
                'is_published' => true,
            ],
            [
                'judul' => 'Program Pelatihan Pelatih Bersertifikat Nasional',
                'kategori' => 'program',
                'ringkasan' => 'Program peningkatan kapasitas pelatih olahraga melalui pelatihan dan sertifikasi internasional.',
                'konten' => '<p>KONI Kota Tangerang meluncurkan program pelatihan pelatih bersertifikat nasional. Program ini bertujuan untuk meningkatkan kualitas pelatih olahraga di seluruh cabang olahraga yang terdaftar.</p><p>Para pelatih akan mengikuti serangkaian pelatihan intensif yang mencakup metodologi latihan modern, sport science, dan manajemen atlet.</p><p>Dengan pelatih yang berkualitas, diharapkan pembinaan atlet dapat berjalan lebih optimal dan menghasilkan prestasi yang membanggakan.</p>',
                'is_published' => true,
            ],
        ];

        foreach ($beritas as $berita) {
            Berita::create(array_merge($berita, ['tanggal_publikasi' => now()]));
        }

        // =============================================
        // EVENT
        // =============================================
        $events = [
            [
                'nama' => 'Turnamen Sepak Bola Piala Walikota 2025',
                'deskripsi' => 'Turnamen sepak bola tahunan tingkat Kota Tangerang',
                'lokasi' => 'Stadion Benteng Tangerang',
                'tanggal_mulai' => now()->addDays(30),
                'tanggal_selesai' => now()->addDays(60),
                'status' => 'upcoming',
                'is_active' => true,
            ],
            [
                'nama' => 'Kejuaraan Bulu Tangkis Terbuka 2025',
                'deskripsi' => 'Kejuaraan bulu tangkis terbuka untuk semua kategori umur',
                'lokasi' => 'GOR Ciledug',
                'tanggal_mulai' => now()->addDays(15),
                'tanggal_selesai' => now()->addDays(17),
                'status' => 'upcoming',
                'is_active' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        // =============================================
        // PENGUMUMAN
        // =============================================
        $pengumumen = [
            [
                'judul' => 'Pendaftaran Atlet Baru Tahun 2025',
                'konten' => "KONI Kota Tangerang membuka pendaftaran atlet baru untuk tahun 2025.\n\nPersyaratan:\n1. Warga Kota Tangerang (KTP/KK)\n2. Usia maksimal 25 tahun\n3. Sehat jasmani dan rohani\n4. Bersedia mengikuti program pembinaan\n\nPendaftaran dibuka mulai tanggal 1 Januari 2025 sampai dengan 31 Januari 2025.\n\nUntuk informasi lebih lanjut, silakan hubungi sekretariat KONI Kota Tangerang.",
                'is_important' => true,
                'is_active' => true,
            ],
            [
                'judul' => 'Jadwal Latihan Selama Bulan Ramadhan',
                'konten' => "Sehubungan dengan datangnya bulan suci Ramadhan, jadwal latihan seluruh cabang olahraga disesuaikan sebagai berikut:\n\n- Latihan pagi: 05.00 - 07.00 WIB\n- Latihan sore: 16.00 - 17.30 WIB\n\nJadwal ini berlaku selama bulan Ramadhan.\n\nTerima kasih atas perhatian dan kerjasamanya.",
                'is_important' => false,
                'is_active' => true,
            ],
        ];

        foreach ($pengumumen as $pengumuman) {
            Pengumuman::create($pengumuman);
        }
    }
}
