<?php

namespace App\Models;

/**
 * InstagramModel
 * Model & Service untuk integrasi postingan Instagram Balai K3 Medan
 * Didesain khusus agar ramah pengembang CMS (CMS Developer Friendly)
 */
class InstagramModel
{
    private static ?string $customDataFile = null;

    public static function setDataFile(?string $path): void
    {
        self::$customDataFile = $path;
    }

    public static function getDataFile(): string
    {
        return self::$customDataFile ?? base_path('data/activities.json');
    }

    /**
     * Mengambil konfigurasi Instagram
     */
    public static function getConfig()
    {
        return config('instagram', [
            'api_enabled' => false,
            'access_token' => '',
            'cache_ttl' => 3600,
            'cache_file' => base_path('data/instagram_cache.json'),
            'fallback_file' => base_path('data/activities.json'),
            'post_limit' => 12,
            'rate_limit_safety' => true,
            'account_url' => 'https://www.instagram.com/balaik3medan',
            'handle' => '@balaik3medan'
        ]);
    }

    /**
     * Mengambil 12 postingan Instagram terbaru
     */
    public static function getLatestPosts($limit = 12)
    {
        $config = self::getConfig();
        $limit = $limit ?: ($config['post_limit'] ?? 12);

        // 1. Cek apakah ada cache yang masih valid
        $cached = self::readCache($config);
        if ($cached !== null && !empty($cached)) {
            return array_slice($cached, 0, $limit);
        }

        // 2. Jika API diaktifkan dan ada token, coba ambil dari API
        if (!empty($config['api_enabled']) && !empty($config['access_token'])) {
            $apiPosts = self::fetchFromInstagramApi($config);
            if ($apiPosts !== null && !empty($apiPosts)) {
                self::writeCache($config, $apiPosts);
                return array_slice($apiPosts, 0, $limit);
            }
        }

        // 3. Fallback: ambil dari file lokal data/activities.json
        return self::getFallbackPosts($limit);
    }

    /**
     * Membaca file cache lokal
     */
    protected static function readCache($config)
    {
        $cacheFile = $config['cache_file'] ?? base_path('data/instagram_cache.json');
        $ttl = $config['cache_ttl'] ?? 3600;

        if (file_exists($cacheFile)) {
            $mtime = filemtime($cacheFile);
            if ((time() - $mtime) < $ttl) {
                $content = file_get_contents($cacheFile);
                $json = json_decode($content, true);
                if (is_array($json) && !empty($json)) {
                    return $json;
                }
            }
        }
        return null;
    }

    /**
     * Menyimpan data postingan ke file cache lokal
     */
    protected static function writeCache($config, array $data)
    {
        $cacheFile = $config['cache_file'] ?? base_path('data/instagram_cache.json');
        $dir = dirname($cacheFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return @file_put_contents($cacheFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
    }

    /**
     * Memanggil Instagram Graph API / Basic Display API
     */
    protected static function fetchFromInstagramApi($config)
    {
        $token = $config['access_token'];
        $limit = $config['post_limit'] ?? 12;
        $url = "https://graph.instagram.com/me/media?fields=id,caption,media_type,media_url,permalink,thumbnail_url,timestamp&limit={$limit}&access_token={$token}";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($httpCode === 429 || $httpCode !== 200 || empty($response)) {
            logger()->warning("[Instagram API] Request gagal. Code: {$httpCode}. Error: {$curlError}");
            return null;
        }

        $result = json_decode($response, true);
        if (!isset($result['data']) || !is_array($result['data'])) {
            return null;
        }

        $normalized = [];
        $idx = 1;
        foreach ($result['data'] as $item) {
            $imageUrl = $item['media_url'] ?? ($item['thumbnail_url'] ?? 'assets/activities/post_1.jpg');
            $caption = $item['caption'] ?? '';
            $lines = explode("\n", trim($caption));
            $title = !empty($lines[0]) ? mb_substr($lines[0], 0, 48) : 'Kegiatan K3 Balai K3 Medan';

            $normalized[] = [
                'id' => $item['id'] ?? $idx,
                'image' => $imageUrl,
                'tag' => 'Instagram Post',
                'title' => $title,
                'caption' => mb_substr($caption, 0, 120) . (mb_strlen($caption) > 120 ? '...' : ''),
                'date' => isset($item['timestamp']) ? date('d M Y', strtotime($item['timestamp'])) : 'Terbaru',
                'url' => $item['permalink'] ?? ($config['account_url'] ?? 'https://www.instagram.com/balaik3medan')
            ];
            $idx++;
        }

        return $normalized;
    }

    /**
     * Membaca postingan cadangan dari data/activities.json
     */
    public static function getFallbackPosts($limit = 12)
    {
        $file = self::getDataFile();
        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);
            if (is_array($data)) {
                return $limit === null ? $data : array_slice($data, 0, $limit);
            }
        }
        return [];
    }

    public static function getAllPosts(): array
    {
        return self::getFallbackPosts(null);
    }

    /**
     * Menyimpan postingan
     */
    public static function savePosts(array $posts)
    {
        $file = self::getDataFile();
        $dir = dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $saved = file_put_contents($file, json_encode(array_values($posts), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) !== false;

        if ($saved && self::$customDataFile === null) {
            $cacheFile = self::getConfig()['cache_file'] ?? base_path('data/instagram_cache.json');
            if (file_exists($cacheFile)) {
                @unlink($cacheFile);
            }
        }

        return $saved;
    }

    /**
     * Profil resmi Instagram
     */
    public static function getProfile()
    {
        return [
            'username' => 'balaik3medan',
            'handle' => '@balaik3medan',
            'name' => 'Balai K3 Medan',
            'badge' => 'Unit Pelaksana Teknis Kemnaker RI',
            'url' => 'https://www.instagram.com/balaik3medan?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw==',
            'avatar' => 'assets/kemnaker.png'
        ];
    }
}
