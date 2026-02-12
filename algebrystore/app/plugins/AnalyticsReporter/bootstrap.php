<?php
use App\Events\EventDispatcher;
return static function (EventDispatcher $events): void {
    $events->listen('order.completed', static fn(array $payload) => null);
};
