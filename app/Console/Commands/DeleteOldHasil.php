<?php

namespace App\Console\Commands;

use App\Models\Hasil;
use Illuminate\Console\Command;

class DeleteOldHasil extends Command
{
    protected $signature   = 'hasil:delete-old';
    protected $description = 'Hapus data hasil yang lebih dari 90 hari';

    public function handle(): void
    {
        $count = Hasil::where('created_at', '<', now()->subDays(90))->count();

        if ($count === 0) {
            $this->info('Tidak ada data yang perlu dihapus.');
            return;
        }

        Hasil::where('created_at', '<', now()->subDays(90))->delete();
        $this->info("Berhasil menghapus {$count} data hasil yang lebih dari 90 hari.");
    }
}
