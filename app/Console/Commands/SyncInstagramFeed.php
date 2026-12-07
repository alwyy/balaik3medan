<?php

namespace App\Console\Commands;

use App\Models\InstagramModel;
use Illuminate\Console\Command;

class SyncInstagramFeed extends Command
{
    protected $signature = 'instagram:sync';

    protected $description = 'Ambil postingan terbaru dari Instagram Graph API ke cache lokal.';

    public function handle(): int
    {
        $result = InstagramModel::syncNow();
        if (!empty($result['synced'])) {
            $this->info("Berhasil sinkronisasi {$result['count']} postingan Instagram terbaru.");
            return self::SUCCESS;
        }

        $this->warn($result['reason'] ?? 'Sinkronisasi Instagram tidak dijalankan.');
        return self::FAILURE;
    }
}
