<?php

declare(strict_types=1);

namespace App\Services;

final class AnalyticsService
{
    public function __construct(private readonly Database $db, private readonly CacheService $cache)
    {
    }

    public function dashboard(): array
    {
        return $this->cache->get('admin.dashboard', [
            'revenue' => [1200, 1900, 3000, 5100, 6200, 7000],
            'sales_growth' => 18.4,
            'top_products' => ['Premium Bag', 'Smart Watch', 'Wireless Earbuds'],
            'top_vendors' => ['Vendor A', 'Vendor B', 'Vendor C'],
            'orders_timeline' => [10, 23, 31, 28, 50, 61],
            'user_growth' => [100, 130, 160, 205, 260, 322],
            'conversion_rate' => 3.7,
            'traffic' => [800, 1000, 1250, 1500, 1700, 2100],
        ]);
    }
}
