<?php

namespace App\Support;

/**
 * Atomic JSON store rooted at storage/app/data/, automatically seeded
 * from read-only repository defaults in data/ when missing.
 */
class JsonDataStore
{
    public static function storagePath(string $filename): string
    {
        return storage_path('app/data/' . ltrim($filename, '/'));
    }

    public static function seedPath(string $filename): string
    {
        return base_path('data/' . ltrim($filename, '/'));
    }

    /**
     * Read JSON data from storage/app/data/, seeding from data/ if needed.
     */
    public static function read(string $filename, array $default = []): array
    {
        $target = self::storagePath($filename);
        $seed = self::seedPath($filename);

        if (!file_exists($target) && file_exists($seed)) {
            $dir = dirname($target);
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            if (is_dir($dir) && is_writable($dir)) {
                @copy($seed, $target);
            }
        }

        $source = file_exists($target) ? $target : $seed;
        if (!file_exists($source)) {
            return $default;
        }

        $raw = file_get_contents($source);
        if ($raw === false) {
            return $default;
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : $default;
    }

    /**
     * Atomically write JSON data to storage/app/data/.
     */
    public static function write(string $filename, array $data): bool
    {
        $target = self::storagePath($filename);
        $dir = dirname($target);
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            return false;
        }

        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            return false;
        }

        $tmp = @tempnam($dir, 'jds_');
        if ($tmp === false) {
            return @file_put_contents($target, $json, LOCK_EX) !== false;
        }

        if (@file_put_contents($tmp, $json) === false) {
            @unlink($tmp);
            return false;
        }

        if (!@rename($tmp, $target)) {
            @unlink($tmp);
            return @file_put_contents($target, $json, LOCK_EX) !== false;
        }

        return true;
    }
}
