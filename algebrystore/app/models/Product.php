<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;

final class Product
{
    public function __construct(private readonly Database $db)
    {
    }

    public function paginate(int $page = 1, int $perPage = 12, ?string $q = null): array
    {
        $pdo = $this->db->pdo();
        if ($pdo === null) {
            return [
                ['id'=>1,'name_ar'=>'منتج تجريبي','name_en'=>'Demo Product','price'=>99.0,'stock'=>25,'vendor_id'=>1],
                ['id'=>2,'name_ar'=>'ساعة ذكية','name_en'=>'Smart Watch','price'=>399.0,'stock'=>50,'vendor_id'=>1],
            ];
        }

        $offset = ($page - 1) * $perPage;
        $sql = 'SELECT id,name_ar,name_en,price,stock,vendor_id FROM products';
        $params = [];

        if ($q) {
            $sql .= ' WHERE name_ar LIKE :q OR name_en LIKE :q';
            $params[':q'] = "%{$q}%";
        }

        $sql .= ' ORDER BY id DESC LIMIT :offset,:limit';
        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
