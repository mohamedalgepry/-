<?php

declare(strict_types=1);

namespace App\Core;

abstract class BaseController extends Controller
{
    public function __construct(protected Container $container)
    {
    }
}
