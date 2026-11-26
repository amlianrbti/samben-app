<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\JobPost;

class JobPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lowongan = [
            ['Warung Makan Bu Budi', 'Pelayan Warung',      'Melayani pembeli dan membersihkan meja, shift siang.', 'harian',  80000,  true],
            ['Warung Makan Bu Budi', 'Tukang Cuci Piring',  'Mencuci peralatan makan, shift malam.',                'harian',  70000,  false],
            ['Fotokopi Cepat',       'Penjaga Fotokopi',    'Melayani fotokopi dan print, paham komputer dasar.',   'bulanan', 1800000, false],
            ['Laundry Bersih Wangi', 'Setrika Pakaian',     'Menyetrika dan melipat pakaian pelanggan.',            'harian',  75000,  true],
            ['Laundry Bersih Wangi', 'Kurir Antar Jemput',  'Mengantar dan menjemput cucian, wajib bawa motor.',    'harian',  90000,  false],
            ['Toko Sembako Berkah',  'Penjaga Toko',        'Melayani pembeli dan menata barang.',                  'bulanan', 2000000, false],
        ];

        foreach ($lowongan as [$namaToko, $judul, $deskripsi, $tipe, $gaji, $urgent]) {
            $toko = Business::where('nama_usaha', $namaToko)->first();

            $toko->jobPosts()->firstOrCreate(
                ['judul' => $judul],
                [
                    'deskripsi'    => $deskripsi,
                    'tipe_gaji'    => $tipe,
                    'besaran_gaji' => $gaji,
                    'is_urgent'    => $urgent,
                    'status'       => 'aktif',
                    'expires_at'   => now()->addDays(7),
                ]
            );
        }
    }
}
