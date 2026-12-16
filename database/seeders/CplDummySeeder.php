<?php

namespace Database\Seeders;

use App\Models\Cpl;
use Illuminate\Database\Seeder;

/**
 * Deskripsi CPL contoh (dummy) untuk 12 CPL. Ganti dengan teks resmi Kurikulum OBE 2024.
 * Jalankan: php artisan db:seed --class=CplDummySeeder
 * Hanya mengubah deskripsi CPL-01 sampai CPL-12; data lain tidak disentuh.
 */
class CplDummySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'CPL-01' => 'Bertakwa kepada Tuhan Yang Maha Esa, menjunjung tinggi nilai kemanusiaan, etika profesi, dan tanggung jawab hukum di bidang teknologi informasi.',
            'CPL-02' => 'Menunjukkan sikap profesional, disiplin, jujur, dan mandiri dalam menyelesaikan pekerjaan serta mampu bekerja sama dalam tim lintas bidang.',
            'CPL-03' => 'Mampu berkomunikasi efektif secara lisan dan tulisan, termasuk menyusun dokumentasi teknis dan mempresentasikan hasil kerja kepada pemangku kepentingan.',
            'CPL-04' => 'Mampu merancang, membangun, dan menguji aplikasi berbasis web dan mobile menggunakan kerangka kerja dan praktik pengembangan perangkat lunak terkini.',
            'CPL-05' => 'Mampu merancang, mengimplementasikan, dan mengelola basis data relasional maupun non-relasional untuk memenuhi kebutuhan pengolahan data organisasi.',
            'CPL-06' => 'Mampu menerapkan konsep algoritma, struktur data, dan pemrograman untuk menyelesaikan masalah komputasi secara efisien.',
            'CPL-07' => 'Mampu merancang, mengonfigurasi, dan mengamankan jaringan komputer serta infrastruktur sistem sesuai standar yang berlaku.',
            'CPL-08' => 'Mampu menganalisis kebutuhan pengguna dan memodelkan sistem informasi menggunakan metode rekayasa perangkat lunak yang sesuai.',
            'CPL-09' => 'Mampu menerapkan prinsip keamanan informasi, termasuk identifikasi ancaman, perlindungan data, dan pengujian kerentanan sistem.',
            'CPL-10' => 'Mampu mengolah dan menganalisis data untuk menghasilkan informasi yang mendukung pengambilan keputusan, termasuk penerapan dasar kecerdasan buatan.',
            'CPL-11' => 'Mampu mengelola proyek teknologi informasi, mencakup perencanaan, penjadwalan, penjaminan mutu, dan evaluasi hasil proyek.',
            'CPL-12' => 'Mampu belajar sepanjang hayat, beradaptasi dengan perkembangan teknologi, dan berinovasi untuk menjawab kebutuhan industri dan masyarakat.',
        ];

        foreach ($data as $kode => $deskripsi) {
            Cpl::updateOrCreate(['kode' => $kode], ['deskripsi' => $deskripsi, 'kurikulum' => 'OBE 2024']);
        }
    }
}
