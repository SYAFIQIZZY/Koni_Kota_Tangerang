<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StrukturPosition;

class StrukturPositionSeeder extends Seeder
{
    public function run(): void
    {
        if (StrukturPosition::count() > 0) {
            return; // avoid duplicate seeding on populated tables
        }

        $now = now();
        $rows = [
            // Puncak
            ['category' => 'ketua-umum', 'name' => 'H. DIRMAN', 'title' => 'Ketua Umum', 'sort_order' => 0],

            // Wakil Ketua
            ['category' => 'wakil-ketua', 'name' => 'Sumardi, SH., MH.', 'title' => 'Wakil Ketua I', 'sort_order' => 1],
            ['category' => 'wakil-ketua', 'name' => 'Drs. H. Acep Suhardiman', 'title' => 'Wakil Ketua II', 'sort_order' => 2],
            ['category' => 'wakil-ketua', 'name' => 'Boyke Akhmad Syafei, S.Ip', 'title' => 'Wakil Ketua III', 'sort_order' => 3],

            // Sekretariat
            ['category' => 'sekretariat', 'name' => 'Drs. Warta Ginting', 'title' => 'Sekretaris Umum', 'sort_order' => 1],
            ['category' => 'sekretariat', 'name' => 'Yudi Iskandar', 'title' => 'Wakil Sekretaris', 'sort_order' => 2],

            // Bendahara
            ['category' => 'bendahara', 'name' => 'Sudirman, SH', 'title' => 'Bendahara Umum', 'sort_order' => 1],
            ['category' => 'bendahara', 'name' => 'Drs. Samsuri', 'title' => 'Wakil Bendahara', 'sort_order' => 2],

            // Audit
            ['category' => 'audit', 'name' => 'Tomi Sugianto, S.H., M.H.', 'title' => 'Audit Internal', 'sort_order' => 1],
            ['category' => 'audit', 'name' => 'Yusuf Hidayat, SE', 'title' => 'Audit Internal', 'sort_order' => 2],
            ['category' => 'audit', 'name' => 'Bachrudin, SE', 'title' => 'Audit Internal', 'sort_order' => 3],

            // Dewan Kehormatan
            ['category' => 'dewan-kehormatan', 'name' => 'Hadi, B.Sc', 'title' => null, 'sort_order' => 1],

            // Dewan Penyantun (list)
            ['category' => 'dewan-penyantun', 'name' => 'Gatot Wibowo, S.Ip', 'title' => null, 'sort_order' => 1],
            ['category' => 'dewan-penyantun', 'name' => 'Tengku Iwan Jayasyah Putra, ST', 'title' => null, 'sort_order' => 2],
            ['category' => 'dewan-penyantun', 'name' => 'Sutikno Slamet, SH', 'title' => null, 'sort_order' => 3],
            ['category' => 'dewan-penyantun', 'name' => 'Drs. H. Marsudi Haryo Putro', 'title' => null, 'sort_order' => 4],
            ['category' => 'dewan-penyantun', 'name' => 'Dr. Asep Ferry Bastian, SE., MM.', 'title' => null, 'sort_order' => 5],
            ['category' => 'dewan-penyantun', 'name' => 'Larigau Samad, SH., MH.', 'title' => null, 'sort_order' => 6],
            ['category' => 'dewan-penyantun', 'name' => 'Theresia Megawati Wijaya, SE', 'title' => null, 'sort_order' => 7],
            ['category' => 'dewan-penyantun', 'name' => 'Wawan Kuswanto, SE., M.Si', 'title' => null, 'sort_order' => 8],
            ['category' => 'dewan-penyantun', 'name' => 'Irman Pujahendra, S.Ip', 'title' => null, 'sort_order' => 9],
            ['category' => 'dewan-penyantun', 'name' => 'Sumarti, S.Ip, M.Ip', 'title' => null, 'sort_order' => 10],
            ['category' => 'dewan-penyantun', 'name' => 'Dwi W.', 'title' => null, 'sort_order' => 11],
            ['category' => 'dewan-penyantun', 'name' => 'Sri Radjasa Chandra', 'title' => null, 'sort_order' => 12],
            ['category' => 'dewan-penyantun', 'name' => 'Kadispora Kota Tangerang', 'title' => null, 'sort_order' => 13],
            ['category' => 'dewan-penyantun', 'name' => 'Kadisdik Kota Tangerang', 'title' => null, 'sort_order' => 14],
            ['category' => 'dewan-penyantun', 'name' => 'Kadisnaker Kota Tangerang', 'title' => null, 'sort_order' => 15],
            ['category' => 'dewan-penyantun', 'name' => 'Kadisdukcapil Kota Tangerang', 'title' => null, 'sort_order' => 16],
            ['category' => 'dewan-penyantun', 'name' => 'Rektor UNIS', 'title' => null, 'sort_order' => 17],
            ['category' => 'dewan-penyantun', 'name' => 'Rektor UMT', 'title' => null, 'sort_order' => 18],
            ['category' => 'dewan-penyantun', 'name' => 'Rektor Univ. Raharja', 'title' => null, 'sort_order' => 19],
            ['category' => 'dewan-penyantun', 'name' => 'Rektor Univ. Yatsi Madani', 'title' => null, 'sort_order' => 20],
            ['category' => 'dewan-penyantun', 'name' => 'Rektor STISIP Yuppentek', 'title' => null, 'sort_order' => 21],

            // Bidang Pembinaan Prestasi
            ['category' => 'bidang-pembinaan-prestasi', 'name' => 'Heru Minwardiani, M.Pd', 'title' => 'Koordinator', 'sort_order' => 1],
            ['category' => 'bidang-pembinaan-prestasi', 'name' => 'Deni Wahyudin, S.Or', 'title' => 'Sub. Permainan', 'sort_order' => 2],
            ['category' => 'bidang-pembinaan-prestasi', 'name' => 'Jaja, S.Pd', 'title' => 'Sub. Konsentrasi', 'sort_order' => 3],
            ['category' => 'bidang-pembinaan-prestasi', 'name' => 'Kusnadi', 'title' => 'Sub. Terukur', 'sort_order' => 4],
            ['category' => 'bidang-pembinaan-prestasi', 'name' => 'Andes Respati W.', 'title' => 'Sub. Bela Diri', 'sort_order' => 5],

            // Bidang Pendidikan & Penataran
            ['category' => 'bidang-pendidikan-penataran', 'name' => 'Oom Sugandi, M.Pd', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-pendidikan-penataran', 'name' => 'Mugi Hartini, S.Pd', 'title' => 'Anggota', 'sort_order' => 2],

            // Bidang Sport Science & IPTEK
            ['category' => 'bidang-sport-science', 'name' => 'Agus Prasetyo, SH', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-sport-science', 'name' => 'RR. Dewi Retno W., S.Psi', 'title' => 'Anggota', 'sort_order' => 2],

            // Bidang Kesehatan, Psikologi & Nutrisi
            ['category' => 'bidang-kesehatan', 'name' => 'dr. Candra Gunawan', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-kesehatan', 'name' => 'dr. Ricky S Pohan', 'title' => 'Anggota', 'sort_order' => 2],

            // Bidang Pembinaan Organisasi
            ['category' => 'bidang-pembinaan-organisasi', 'name' => 'Arsani Maidi, ST', 'title' => 'Koordinator', 'sort_order' => 1],
            ['category' => 'bidang-pembinaan-organisasi', 'name' => 'Eddy Sofyan', 'title' => 'Anggota', 'sort_order' => 2],
            ['category' => 'bidang-pembinaan-organisasi', 'name' => 'Acep G.K.', 'title' => 'Anggota', 'sort_order' => 3],

            // Bidang Pembinaan Hukum
            ['category' => 'bidang-hukum', 'name' => 'Tomy Rano A., S.H., M.H.', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-hukum', 'name' => 'Abdul Gofur', 'title' => 'Anggota', 'sort_order' => 2],
            ['category' => 'bidang-hukum', 'name' => 'Achmad Bustomi', 'title' => 'Anggota', 'sort_order' => 3],

            // Bidang Penelitian & Pengembangan
            ['category' => 'bidang-litbang', 'name' => 'Susilo Wardoyo, S.H., M.H.', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-litbang', 'name' => 'H. Irwan Salam', 'title' => 'Anggota', 'sort_order' => 2],

            // Bidang Perencanaan & Anggaran
            ['category' => 'bidang-perencanaan-anggaran', 'name' => 'Tuhpatul Ahwazi, SE, AK', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-perencanaan-anggaran', 'name' => 'Andia S. Rahman', 'title' => 'Anggota', 'sort_order' => 2],

            // Bidang Umum & Perlengkapan
            ['category' => 'bidang-umum-perlengkapan', 'name' => 'Ary Setyowati, M.Pd', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-umum-perlengkapan', 'name' => 'M. Ichram', 'title' => 'Anggota', 'sort_order' => 2],
            ['category' => 'bidang-umum-perlengkapan', 'name' => 'Dra. Eny Nuraeni', 'title' => 'Anggota', 'sort_order' => 3],

            // Bidang Pengumpulan Data
            ['category' => 'bidang-pengumpulan-data', 'name' => 'Ir. Dadan Hudaya', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-pengumpulan-data', 'name' => 'Mukmin K.', 'title' => 'Anggota', 'sort_order' => 2],
            ['category' => 'bidang-pengumpulan-data', 'name' => 'Eka Zakaria', 'title' => 'Anggota', 'sort_order' => 3],

            // Bidang Media Humas
            ['category' => 'bidang-media-humas', 'name' => 'Abdul Majid', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-media-humas', 'name' => 'Akhmad K.', 'title' => 'Anggota', 'sort_order' => 2],
            ['category' => 'bidang-media-humas', 'name' => 'Aden Gumilar', 'title' => 'Anggota', 'sort_order' => 3],

            // Bidang Kerjasama & HAL
            ['category' => 'bidang-kerjasama-hal', 'name' => 'Dra. Pergunan Tarigan', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-kerjasama-hal', 'name' => 'Damiati', 'title' => 'Anggota', 'sort_order' => 2],
            ['category' => 'bidang-kerjasama-hal', 'name' => 'Arief Hidayat', 'title' => 'Anggota', 'sort_order' => 3],

            // Bidang SDM & Kesejahteraan
            ['category' => 'bidang-sdm-kesejahteraan', 'name' => 'Nana Setiana', 'title' => 'Ketua', 'sort_order' => 1],
            ['category' => 'bidang-sdm-kesejahteraan', 'name' => 'H. Agus Nurcahyo', 'title' => 'Anggota', 'sort_order' => 2],
            ['category' => 'bidang-sdm-kesejahteraan', 'name' => 'Khairul B.S.', 'title' => 'Anggota', 'sort_order' => 3],
        ];

        $rows = array_map(function ($row) use ($now) {
            return array_merge($row, [
                'photo_path' => $row['photo_path'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }, $rows);

        StrukturPosition::insert($rows);
    }
}
