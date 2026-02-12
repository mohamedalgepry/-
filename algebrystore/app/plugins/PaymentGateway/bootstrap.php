<?php
use App\Events\EventDispatcher;
return static function (EventDispatcher $events): void {
    $events->listen('order.created', static fn(array $payload) => null);
};
