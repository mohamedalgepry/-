<?php

declare(strict_types=1);

namespace App\Jobs;

final class ProcessOrderJob
{
    public function handle(array $payload): void
    {
        // Example: payment capture, stock sync, notification fan-out.
        file_put_contents(app_path('storage/logs/orders.log'), json_encode($payload) . PHP_EOL, FILE_APPEND);
    }
}
