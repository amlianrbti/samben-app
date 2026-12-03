<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ResetPassword extends Command
{
    protected $signature = 'samben:reset-password {no_wa : Nomor WhatsApp akun (08xx atau 628xx)}';

    protected $description = 'Buat kata sandi sementara untuk pengguna yang lupa kata sandi (setelah identitas diverifikasi admin)';

    public function handle(): int
    {
        $no = User::normalizeWa($this->argument('no_wa'));
        $user = User::where('no_wa', $no)->first();

        if (! $user) {
            $this->error("Akun dengan nomor {$no} tidak ditemukan.");

            return self::FAILURE;
        }

        $this->line("Nama: {$user->nama} ({$user->role})");
        $this->line('Kontak pemulihan terdaftar: '.($user->kontak_pemulihan ?: '-'));
        if (! $this->confirm('Identitas pengguna sudah diverifikasi lewat WhatsApp?')) {
            $this->warn('Dibatalkan.');

            return self::FAILURE;
        }

        $temp = Str::random(8);
        $user->update(['password' => $temp]); // cast "hashed" di model User menyimpan hash, bukan teks asli

        $this->info("Kata sandi sementara untuk {$no}: {$temp}");
        $this->line('Kirim lewat WhatsApp dan minta pengguna menggantinya di menu Profil.');

        return self::SUCCESS;
    }
}
