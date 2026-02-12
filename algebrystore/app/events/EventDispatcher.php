<?php

declare(strict_types=1);

namespace App\Events;

final class EventDispatcher
{
    /** @var array<string,array<int,callable>> */
    private array $listeners = [];

    public function listen(string $event, callable $callback): void
    {
        $this->listeners[$event][] = $callback;
    }

    public function dispatch(string $event, array $payload = []): void
    {
        foreach ($this->listeners[$event] ?? [] as $listener) {
            $listener($payload);
        }
    }
}
