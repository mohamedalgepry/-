<?php

declare(strict_types=1);

namespace App\Core;

final class Autoloader
{
    public function __construct(private readonly string $basePath)
    {
    }

    public function register(): void
    {
        spl_autoload_register(function (string $class): void {
            if (!str_starts_with($class, 'App\\')) {
                return;
            }

            $relative = str_replace('App\\', '', $class);
            $relative = str_replace('\\', DIRECTORY_SEPARATOR, $relative);
            $file = $this->basePath . DIRECTORY_SEPARATOR . strtolower($relative[0]) . substr($relative, 1) . '.php';

            if (is_file($file)) {
                require $file;
            }
        });
    }
}
