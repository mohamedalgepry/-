<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;

final class Order
{
    public function __construct(private readonly Database $db)
    {
    }

    public function create(array $payload): int
    {
        $pdo = $this->db->pdo();
        if ($pdo === null) {
            return random_int(1000, 9999);
        }

        $stmt = $pdo->prepare('INSERT INTO orders (user_id,vendor_id,status,total,created_at) VALUES (:user,:vendor,:status,:total,NOW())');
        $stmt->execute([
            ':user' => $payload['user_id'],
            ':vendor' => $payload['vendor_id'],
            ':status' => 'pending',
            ':total' => $payload['total'],
        ]);

        return (int) $pdo->lastInsertId();
    }
}
