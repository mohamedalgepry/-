<?php

declare(strict_types=1);

namespace App\Services;

use App\Events\EventDispatcher;

final class PluginManager
{
    /** @var array<string,array<string,mixed>> */
    private array $plugins = [];

    public function __construct(private readonly string $pluginPath, private readonly EventDispatcher $events)
    {
    }

    public function discover(): void
    {
        foreach (glob($this->pluginPath . '/*/plugin.php') ?: [] as $manifest) {
            $plugin = require $manifest;
            $plugin['path'] = dirname($manifest);
            $this->plugins[$plugin['slug']] = $plugin;
        }
    }

    public function bootEnabled(): void
    {
        foreach ($this->plugins as $plugin) {
            if (($plugin['enabled'] ?? false) !== true) {
                continue;
            }

            $boot = $plugin['path'] . '/bootstrap.php';
            if (is_file($boot)) {
                $hooks = require $boot;
                if (is_callable($hooks)) {
                    $hooks($this->events);
                }
            }
        }
    }

    public function all(): array
    {
        return $this->plugins;
    }
}
