<?php
use App\Events\EventDispatcher;
return static function (EventDispatcher $events): void {
    $events->listen('product.updated', static fn(array $payload) => null);
};
