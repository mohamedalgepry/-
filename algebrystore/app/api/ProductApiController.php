<?php

declare(strict_types=1);

namespace App\Api;

use App\Core\BaseController;
use App\Models\Product;
use App\Services\Database;

final class ProductApiController extends BaseController
{
    public function index(): array
    {
        $page = (int) ($_GET['page'] ?? 1);
        $q = isset($_GET['q']) ? trim((string) $_GET['q']) : null;
        $items = (new Product($this->container->get(Database::class)))->paginate($page, 10, $q);

        return $this->json(['data' => $items, 'pagination' => ['page' => $page, 'count' => count($items)]]);
    }
}
