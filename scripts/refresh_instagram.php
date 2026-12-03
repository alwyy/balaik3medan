<?php
/**
 * CLI Helper Script untuk CMS: Refresh Data Instagram
 * Jalankan via terminal atau Cron Job:
 * php scripts/refresh_instagram.php
 */

use App\Models\InstagramModel;

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Balai K3 Medan - Instagram Synchronizer ===\n";

$config = InstagramModel::getConfig();
echo "Status API: " . (!empty($config['api_enabled']) ? "AKTIF" : "NON-AKTIF (Menggunakan Fallback)") . "\n";
echo "Akun: " . ($config['handle'] ?? '@balaik3medan') . "\n";

$posts = InstagramModel::getLatestPosts(12);

echo "Berhasil memuat " . count($posts) . " postingan kegiatan terbaru.\n";
foreach ($posts as $i => $post) {
    echo "[" . ($i + 1) . "] " . ($post['title'] ?? 'Tanpa Judul') . " (" . ($post['tag'] ?? 'Instagram') . ")\n";
}

echo "\nProses sinkronisasi selesai.\n";
