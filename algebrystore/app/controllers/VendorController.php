<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Vendor;
use App\Services\Database;

final class VendorController extends BaseController
{
    public function index(): array
    {
        $vendors = (new Vendor($this->container->get(Database::class)))->all();

        return [
            'status' => 200,
            'headers' => ['Content-Type' => 'text/html; charset=utf-8'],
            'body' => $this->view('vendor/index', compact('vendors')),
        ];
    }
}
