<?php

declare(strict_types=1);

use App\Api\AuthController;
use App\Api\CartApiController;
use App\Api\OrderApiController;
use App\Api\ProductApiController;
use App\Api\VendorApiController;

$this->router()->add('POST', '/api/auth/login', [AuthController::class, 'login']);
$this->router()->add('POST', '/api/auth/register', [AuthController::class, 'register']);
$this->router()->add('GET', '/api/products', [ProductApiController::class, 'index']);
$this->router()->add('GET', '/api/vendors', [VendorApiController::class, 'index']);
$this->router()->add('GET', '/api/cart', [CartApiController::class, 'index']);
$this->router()->add('POST', '/api/cart', [CartApiController::class, 'store']);
$this->router()->add('POST', '/api/orders', [OrderApiController::class, 'store']);
$this->router()->add('GET', '/api/categories', fn () => ['status'=>200,'headers'=>['Content-Type'=>'application/json'],'body'=>json_encode(['data'=>[]])]);
