<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Product;
use App\Services\Database;
use App\Services\SeoService;

final class HomeController extends BaseController
{
    public function index(): array
    {
        $products = (new Product($this->container->get(Database::class)))->paginate(1, 8);
        $seo = $this->container->get(SeoService::class)->meta('Algebrystore', 'منصة تجارة إلكترونية متعددة البائعين', '/');

        return [
            'status' => 200,
            'headers' => ['Content-Type' => 'text/html; charset=utf-8'],
            'body' => $this->view('home/index', compact('products', 'seo')),
        ];
    }
}
