<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Helper bersama untuk membaca, menyimpan, dan mereset konten halaman berbasis JSON.
 */
abstract class JsonContentStore
{
    /** @var array<string, string|null> */
    private static array $customFiles = [];

    abstract protected static function defaultFileName(): string;

    abstract public static function defaults(): array;

    public static function setDataFile(?string $path): void
    {
        self::$customFiles[static::class] = $path;
    }

    public static function getDataFile(): string
    {
        $custom = self::$customFiles[static::class] ?? null;

        return $custom ?? base_path('data/' . static::defaultFileName());
    }

    public static function getData(): array
    {
        $defaults = static::defaults();
        $file = static::getDataFile();

        if (!file_exists($file)) {
            return $defaults;
        }

        $decoded = json_decode((string) file_get_contents($file), true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        return self::mergeWithDefaults($defaults, $decoded);
    }

    public static function saveData(array $data): bool
    {
        $file = static::getDataFile();
        $dir = dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $merged = self::mergeWithDefaults(static::defaults(), $data);
        $json = json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $json !== false && file_put_contents($file, $json) !== false;
    }

    public static function resetToDefaults(): bool
    {
        return static::saveData(static::defaults());
    }

    /**
     * Simpan file yang diunggah ke disk public_uploads dan kembalikan path relatifnya.
     */
    public static function storeUploadedFile(?UploadedFile $file, string $folder, string $fallback = ''): string
    {
        if ($file && $file->isValid()) {
            $storedPath = $file->store($folder, 'public_uploads');
            if ($storedPath) {
                return 'uploads/' . ltrim($storedPath, '/');
            }
        }

        return $fallback;
    }

    /**
     * Simpan file gambar yang diunggah ke disk public_uploads dan kembalikan path relatifnya.
     */
    public static function storeUploadedImage(?UploadedFile $file, string $folder, string $fallback): string
    {
        return self::storeUploadedFile($file, $folder, $fallback);
    }

    /**
     * Hapus file yang pernah diunggah ke disk public_uploads.
     */
    public static function deleteUploadedFile(?string $relativePath): void
    {
        $path = trim((string) $relativePath);
        if (str_starts_with($path, 'uploads/')) {
            $diskPath = substr($path, strlen('uploads/'));
            if ($diskPath !== '' && Storage::disk('public_uploads')->exists($diskPath)) {
                Storage::disk('public_uploads')->delete($diskPath);
            }
        }
    }

    /**
     * Gabungkan array secara terstruktur tanpa menimpa array list.
     */
    protected static function mergeWithDefaults(array $defaults, array $stored): array
    {
        $result = $defaults;

        foreach ($defaults as $key => $defaultVal) {
            if (!array_key_exists($key, $stored)) {
                continue;
            }

            $storedVal = $stored[$key];
            if (is_array($defaultVal) && is_array($storedVal)) {
                if (array_is_list($defaultVal)) {
                    $result[$key] = !empty($storedVal) ? array_values($storedVal) : $defaultVal;
                } else {
                    $result[$key] = self::mergeWithDefaults($defaultVal, $storedVal);
                }
            } elseif (is_string($defaultVal) && is_string($storedVal)) {
                $result[$key] = $storedVal;
            } elseif (is_bool($defaultVal) && is_bool($storedVal)) {
                $result[$key] = $storedVal;
            }
        }

        return $result;
    }
}
