<?php

namespace App\Console\Commands;

use App\Models\JobPost;
use Illuminate\Console\Command;

class ExpireJobs extends Command
{
    protected $signature = 'samben:expire-jobs';

    protected $description = 'Tandai lowongan yang masa tayangnya habis sebagai expired';

    public function handle(): int
    {
        $n = JobPost::where('status', 'aktif')->where('expires_at', '<', now())->update(['status' => 'expired']);
        $this->info("{$n} lowongan ditandai expired.");

        return self::SUCCESS;
    }
}
