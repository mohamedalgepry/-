<?php

declare(strict_types=1);

namespace App\Api;

use App\Core\BaseController;
use App\Models\Vendor;
use App\Services\Database;

final class VendorApiController extends BaseController
{
    public function index(): array
    {
        $vendors = (new Vendor($this->container->get(Database::class)))->all();
        return $this->json(['data' => $vendors]);
    }
}
