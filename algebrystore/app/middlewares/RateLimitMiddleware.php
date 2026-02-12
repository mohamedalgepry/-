<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Services\CacheService;

final class RateLimitMiddleware
{
    public function __construct(private readonly CacheService $cache, private readonly array $config)
    {
    }

    public function handle(): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
        $key = 'ratelimit:' . $ip;
        $hits = (int) $this->cache->get($key, 0);

        if ($hits >= $this->config['max_attempts']) {
            http_response_code(429);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Too Many Requests']);
            exit;
        }

        $this->cache->put($key, $hits + 1, $this->config['window']);
    }
}
