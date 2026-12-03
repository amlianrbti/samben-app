<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['Bagaimana cara melamar lowongan di Samben?', 'Daftar sebagai pencari kerja dengan nomor WhatsApp aktif, lengkapi profil singkat, pilih lowongan terdekat, lalu tekan tombol Lamar. Status lamaran bisa dipantau di menu Lamaran Saya.'],
            ['Bagaimana cara pemilik usaha memasang lowongan?', 'Daftar sebagai pemilik usaha, lengkapi profil usaha (nama, kategori, alamat, titik peta, foto), lalu isi posisi, tipe gaji harian atau bulanan, dan masa tayang. Lowongan langsung muncul bagi pencari kerja sekitar.'],
            ['Apakah nomor WhatsApp pemilik usaha aman?', 'Nomor tidak ditampilkan di halaman lowongan. Lewat WA Direct Bridge, pemilik usaha sendiri yang memilih pelamar mana yang dihubungi untuk wawancara.'],
            ['Tips menghindari penipuan lowongan', 'Jangan transfer uang untuk administrasi, seragam, atau pelatihan. Cek alamat dan lokasi usaha sebelum wawancara, wawancara di tempat usaha atau tempat ramai, dan laporkan lowongan yang mencurigakan.'],
        ];

        foreach ($faqs as [$tanya, $jawab]) {
            Faq::updateOrCreate(['pertanyaan' => $tanya], ['jawaban' => $jawab]);
        }
    }
}
