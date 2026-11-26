<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Application;
use App\Models\JobPost;
use App\Models\User;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $post   = JobPost::where('judul', 'Pelayan Warung')->first();
        $pelamar = User::where('role', 'pencari')->get();

        foreach ($pelamar as $i => $user) {
            Application::firstOrCreate(
                ['job_post_id' => $post->id, 'user_id' => $user->id],
                ['status' => $i === 0 ? 'wawancara' : 'baru']
            );
        }
    }
}
