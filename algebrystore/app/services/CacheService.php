<?php

declare(strict_types=1);

namespace App\Services;

final class CacheService
{
    public function __construct(private readonly string $path)
    {
        if (!is_dir($path)) {
            mkdir($path, 0775, true);
        }
    }

    public function put(string $key, mixed $data, int $ttl = 300): void
    {
        $payload = ['expires' => time() + $ttl, 'data' => $data];
        file_put_contents($this->file($key), serialize($payload), LOCK_EX);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $file = $this->file($key);
        if (!is_file($file)) {
            return $default;
        }

        $payload = unserialize((string) file_get_contents($file));
        if (!is_array($payload) || time() > ($payload['expires'] ?? 0)) {
            @unlink($file);
            return $default;
        }

        return $payload['data'];
    }

    private function file(string $key): string
    {
        return $this->path . '/' . sha1($key) . '.cache';
    }
}
