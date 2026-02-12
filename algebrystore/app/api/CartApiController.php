<?php

declare(strict_types=1);

namespace App\Api;

use App\Core\BaseController;

final class CartApiController extends BaseController
{
    public function index(): array
    {
        $cart = $_SESSION['cart'] ?? [];
        return $this->json(['data' => array_values($cart)]);
    }

    public function store(): array
    {
        $item = json_decode((string) file_get_contents('php://input'), true) ?? [];
        $_SESSION['cart'][] = $item;
        return $this->json(['message' => 'added', 'cart_count' => count($_SESSION['cart'])], 201);
    }
}
