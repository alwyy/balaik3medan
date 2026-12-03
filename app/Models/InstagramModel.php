<?php

namespace App\Models;

/**
 * InstagramModel
 * Model & Service untuk integrasi postingan Instagram Balai K3 Medan
 * Didesain khusus agar ramah pengembang CMS (CMS Developer Friendly)
 */
class InstagramModel
{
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
     * Validasi URL eksternal agar hanya mengizinkan skema http/https
     */
    public static function sanitizeUrl(?string $url, string $fallback = 'https://www.instagram.com/balaik3medan'): string
    {
        $url = trim((string) $url);
        if ($url !== '' && preg_match('#^https?://#i', $url) && filter_var($url, FILTER_VALIDATE_URL)) {
            return $url;
        }
        return $fallback;
    }

    /**
     * Validasi path gambar lokal (assets/...) atau URL http/https
     */
    public static function sanitizeImage(?string $image, string $fallback = 'assets/activities/post_1.jpg'): string
    {
        $image = trim((string) $image);
        if ($image === '') {
            return $fallback;
        }
        if (preg_match('#^https?://#i', $image) && filter_var($image, FILTER_VALIDATE_URL)) {
            return $image;
        }
        if (!str_contains($image, '..') && !str_contains($image, ':') && preg_match('#^assets/[a-zA-Z0-9_./ -]+$#', $image)) {
            return $image;
        }
        return $fallback;
    }

    /**
     * Normalisasi dan sanitasi item postingan
     */
    protected static function sanitizePosts(array $posts, string $defaultAccountUrl = 'https://www.instagram.com/balaik3medan'): array
    {
        $safe = [];
        foreach ($posts as $idx => $item) {
            if (!is_array($item)) {
                continue;
            }
            $item['image'] = self::sanitizeImage($item['image'] ?? null);
            $item['url'] = self::sanitizeUrl($item['url'] ?? null, $defaultAccountUrl);
            $safe[] = $item;
        }
        return $safe;
    }

    /**
     * Mengambil 12 postingan Instagram terbaru
     */
    public static function getLatestPosts($limit = 12)
    {
        $config = self::getConfig();
        $limit = max(1, (int) ($limit ?: ($config['post_limit'] ?? 12)));
        $defaultUrl = self::sanitizeUrl($config['account_url'] ?? null);

        // 1. Cek apakah ada cache yang masih valid
        $cached = self::readCache($config);
        if ($cached !== null && !empty($cached)) {
            return array_slice(self::sanitizePosts($cached, $defaultUrl), 0, $limit);
        }

        // 2. Jika API diaktifkan dan ada token, coba ambil dari API
        if (!empty($config['api_enabled']) && !empty($config['access_token'])) {
            $apiPosts = self::fetchFromInstagramApi($config);
            if ($apiPosts !== null && !empty($apiPosts)) {
                $sanitized = self::sanitizePosts($apiPosts, $defaultUrl);
                self::writeCache($config, $sanitized);
                return array_slice($sanitized, 0, $limit);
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
        $token = (string) ($config['access_token'] ?? '');
        $limit = max(1, min(50, (int) ($config['post_limit'] ?? 12)));
        $url = "https://graph.instagram.com/me/media?fields=id,caption,media_type,media_url,permalink,thumbnail_url,timestamp&limit={$limit}";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
        ]);
        if (defined('CURLPROTO_HTTPS')) {
            curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTPS);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErrno = curl_errno($ch);
        curl_close($ch);

        if ($httpCode === 429 || $httpCode !== 200 || empty($response)) {
            logger()->warning("[Instagram API] Request gagal. Code: {$httpCode}. Errno: {$curlErrno}");
            return null;
        }

        $result = json_decode($response, true);
        if (!isset($result['data']) || !is_array($result['data'])) {
            return null;
        }

        $defaultUrl = self::sanitizeUrl($config['account_url'] ?? null);
        $normalized = [];
        $idx = 1;
        foreach ($result['data'] as $item) {
            if (!is_array($item)) {
                continue;
            }
            $imageUrl = self::sanitizeImage($item['media_url'] ?? ($item['thumbnail_url'] ?? null));
            $caption = (string) ($item['caption'] ?? '');
            $lines = explode("\n", trim($caption));
            $title = !empty($lines[0]) ? mb_substr($lines[0], 0, 48) : 'Kegiatan K3 Balai K3 Medan';

            $normalized[] = [
                'id' => $item['id'] ?? $idx,
                'image' => $imageUrl,
                'tag' => 'Instagram Post',
                'title' => $title,
                'caption' => mb_substr($caption, 0, 120) . (mb_strlen($caption) > 120 ? '...' : ''),
                'date' => isset($item['timestamp']) ? date('d M Y', strtotime($item['timestamp'])) : 'Terbaru',
                'url' => self::sanitizeUrl($item['permalink'] ?? null, $defaultUrl)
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
        $limit = max(1, (int) $limit);
        $file = base_path('data/activities.json');
        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);
            if (is_array($data)) {
                return array_slice(self::sanitizePosts($data), 0, $limit);
            }
        }
        return [];
    }

    /**
     * Menyimpan postingan
     */
    public static function savePosts(array $posts)
    {
        $file = base_path('data/activities.json');
        $dir = dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return file_put_contents($file, json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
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
