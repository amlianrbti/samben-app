<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Kuliner', 'Laundry', 'Fotokopi', 'Toko Kelontong', 'Bengkel'] as $nama) {
            Category::firstOrCreate(['nama' => $nama]);
        }
    }
}
