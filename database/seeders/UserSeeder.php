<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Budi Santoso',  'no_wa' => '081234567801', 'usia' => 40, 'jenis_kelamin' => 'L', 'role' => 'pemilik'],
            ['nama' => 'Sri Wahyuni',   'no_wa' => '081234567802', 'usia' => 36, 'jenis_kelamin' => 'P', 'role' => 'pemilik'],
            ['nama' => 'Andi Pratama',  'no_wa' => '081234567811', 'usia' => 21, 'jenis_kelamin' => 'L', 'role' => 'pencari'],
            ['nama' => 'Siti Aminah',   'no_wa' => '081234567812', 'usia' => 23, 'jenis_kelamin' => 'P', 'role' => 'pencari'],
            ['nama' => 'Rizky Fauzan',  'no_wa' => '081234567813', 'usia' => 19, 'jenis_kelamin' => 'L', 'role' => 'pencari'],
        ];

        foreach ($data as $u) {
            User::firstOrCreate(
                ['no_wa' => $u['no_wa']],
                $u + ['password' => Hash::make('password'), 'alamat' => 'Malang']
            );
        }
    }
}
