<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class Container
{
    /** @var array<string,mixed> */
    private array $entries = [];

    public function set(string $id, mixed $entry): void
    {
        $this->entries[$id] = $entry;
    }

    public function get(string $id): mixed
    {
        if (!array_key_exists($id, $this->entries)) {
            throw new RuntimeException("Service {$id} not found.");
        }

        return $this->entries[$id];
    }
}
