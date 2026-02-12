<?php

declare(strict_types=1);

namespace App\Core;

use App\Events\EventDispatcher;
use App\Middlewares\SecurityHeadersMiddleware;
use App\Middlewares\RateLimitMiddleware;
use App\Services\AnalyticsService;
use App\Services\AuthService;
use App\Services\CacheService;
use App\Services\Database;
use App\Services\PluginManager;
use App\Services\QueueService;
use App\Services\SeoService;

final class Application
{
    private Container $container;
    private Router $router;

    public function __construct(private readonly array $config, private readonly array $dbConfig)
    {
        $this->container = new Container();
        $this->router = new Router();
    }

    public function bootstrap(): void
    {
        date_default_timezone_set($this->config['timezone']);
        session_name($this->config['session']['name']);
        session_start([
            'cookie_httponly' => true,
            'cookie_secure' => false,
            'cookie_samesite' => 'Lax',
            'use_strict_mode' => true,
        ]);

        $database = new Database($this->dbConfig);
        $cache = new CacheService($this->config['paths']['cache']);
        $events = new EventDispatcher();
        $queue = new QueueService($this->config['paths']['queue']);

        $this->container->set(Database::class, $database);
        $this->container->set(CacheService::class, $cache);
        $this->container->set(EventDispatcher::class, $events);
        $this->container->set(QueueService::class, $queue);
        $this->container->set(AnalyticsService::class, new AnalyticsService($database, $cache));
        $this->container->set(AuthService::class, new AuthService($this->config['security']));
        $this->container->set(SeoService::class, new SeoService($this->config['app_url']));

        $plugins = new PluginManager($this->config['paths']['plugins'], $events);
        $plugins->discover();
        $plugins->bootEnabled();
        $this->container->set(PluginManager::class, $plugins);

        (new SecurityHeadersMiddleware())->handle();
        (new RateLimitMiddleware($cache, $this->config['security']['rate_limit']))->handle();

        require __DIR__ . '/../routes/web.php';
        require __DIR__ . '/../routes/api.php';
    }

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        $response = $this->router->dispatch($method, $uri, $this->container);
        http_response_code($response['status']);

        foreach ($response['headers'] as $k => $v) {
            header("$k: $v");
        }

        echo $response['body'];
    }

    public function router(): Router
    {
        return $this->router;
    }

    public function container(): Container
    {
        return $this->container;
    }
}
