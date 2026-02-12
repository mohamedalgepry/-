<?php

declare(strict_types=1);

namespace App\Api;

use App\Core\BaseController;
use App\Models\Order;
use App\Services\Database;
use App\Services\QueueService;

final class OrderApiController extends BaseController
{
    public function store(): array
    {
        $payload = json_decode((string) file_get_contents('php://input'), true) ?? [];
        $payload += ['user_id' => 1, 'vendor_id' => 1, 'total' => 0];

        $id = (new Order($this->container->get(Database::class)))->create($payload);
        $this->container->get(QueueService::class)->push('OrderCreated', ['order_id' => $id]);

        return $this->json(['order_id' => $id, 'status' => 'queued'], 201);
    }
}
