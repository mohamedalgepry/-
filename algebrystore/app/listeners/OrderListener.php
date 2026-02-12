<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Services\QueueService;

final class OrderListener
{
    public function __construct(private readonly QueueService $queue)
    {
    }

    public function onCreated(array $payload): void
    {
        $this->queue->push('ProcessOrderJob', $payload);
    }
}
