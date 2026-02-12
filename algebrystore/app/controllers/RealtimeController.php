<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;

final class RealtimeController extends BaseController
{
    public function stream(): array
    {
        return [
            'status' => 200,
            'headers' => ['Content-Type' => 'text/event-stream', 'Cache-Control' => 'no-cache'],
            'body' => "event: stock\ndata: {\"product_id\":1,\"stock\":42}\n\n",
        ];
    }
}
