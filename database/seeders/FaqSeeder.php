<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            ['Apakah melamar di Samben berbayar?', 'Tidak. Melamar gratis. Waspadai pihak yang meminta uang dan laporkan lowongannya.'],
            ['Bagaimana cara melihat lowongan terdekat?', 'Aktifkan lokasi, lalu lowongan akan diurutkan dari yang terdekat.'],
        ];

        foreach ($faqs as [$tanya, $jawab]) {
            Faq::firstOrCreate(['pertanyaan' => $tanya], ['jawaban' => $jawab]);
        }
    }
}
