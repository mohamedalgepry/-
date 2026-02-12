<?php
use App\Events\EventDispatcher;
return static function (EventDispatcher $events): void {
    $events->listen('checkout.before', static fn(array $payload) => null);
};
