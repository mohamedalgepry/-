<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\HomeController;
use App\Controllers\VendorController;
use App\Controllers\RealtimeController;

$this->router()->add('GET', '/', [HomeController::class, 'index']);
$this->router()->add('GET', '/vendors', [VendorController::class, 'index']);
$this->router()->add('GET', '/admin/dashboard', [AdminController::class, 'dashboard']);

$this->router()->add('GET', '/realtime/stream', [RealtimeController::class, 'stream']);
