<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\Category;
use App\Models\User;

class BusinessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $budi = User::where('no_wa', '081234567801')->first();
        $sri  = User::where('no_wa', '081234567802')->first();

        $toko = [
            ['owner' => $budi, 'kategori' => 'Kuliner',        'nama_usaha' => 'Warung Makan Bu Budi', 'alamat' => 'Jl. Veteran, Malang',  'latitude' => -7.9525, 'longitude' => 112.6128],
            ['owner' => $budi, 'kategori' => 'Fotokopi',       'nama_usaha' => 'Fotokopi Cepat',       'alamat' => 'Jl. Dinoyo, Malang',    'latitude' => -7.9462, 'longitude' => 112.6055],
            ['owner' => $sri,  'kategori' => 'Laundry',        'nama_usaha' => 'Laundry Bersih Wangi', 'alamat' => 'Jl. Soekarno-Hatta, Malang', 'latitude' => -7.9380, 'longitude' => 112.6310],
            ['owner' => $sri,  'kategori' => 'Toko Kelontong', 'nama_usaha' => 'Toko Sembako Berkah',  'alamat' => 'Jl. Kawi, Malang',      'latitude' => -7.9827, 'longitude' => 112.6307],
        ];

        foreach ($toko as $t) {
            Business::firstOrCreate(
                ['nama_usaha' => $t['nama_usaha']],
                [
                    'user_id'     => $t['owner']->id,
                    'category_id' => Category::where('nama', $t['kategori'])->first()->id,
                    'alamat'      => $t['alamat'],
                    'latitude'    => $t['latitude'],
                    'longitude'   => $t['longitude'],
                    'template_wawancara' => 'Halo, kami tertarik dengan lamaran Anda. Mohon datang untuk wawancara.',
                    'template_ditolak'   => 'Terima kasih sudah melamar. Mohon maaf, saat ini kami belum bisa menerima Anda.',
                ]
            );
        }
    }
}
