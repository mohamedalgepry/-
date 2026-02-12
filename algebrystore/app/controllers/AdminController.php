<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Services\AnalyticsService;

final class AdminController extends BaseController
{
    public function dashboard(): array
    {
        $metrics = $this->container->get(AnalyticsService::class)->dashboard();

        return [
            'status' => 200,
            'headers' => ['Content-Type' => 'text/html; charset=utf-8'],
            'body' => $this->view('admin/dashboard', compact('metrics')),
        ];
    }
}
