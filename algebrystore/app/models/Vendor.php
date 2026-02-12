<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;

final class Vendor
{
    public function __construct(private readonly Database $db)
    {
    }

    public function all(): array
    {
        $pdo = $this->db->pdo();
        if ($pdo === null) {
            return [['id'=>1,'name'=>'Vendor One','store_name'=>'Store One','rating'=>4.8]];
        }

        return $pdo->query('SELECT id,name,store_name,rating FROM vendors ORDER BY rating DESC')->fetchAll();
    }
}
