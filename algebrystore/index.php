<?php

declare(strict_types=1);

use App\Core\Application;

require __DIR__ . '/app/helpers/common.php';
require __DIR__ . '/app/core/Autoloader.php';

$autoloader = new App\Core\Autoloader(__DIR__ . '/app');
$autoloader->register();

$config = require __DIR__ . '/config/app.php';
$dbConfig = require __DIR__ . '/config/database.php';

$app = new Application($config, $dbConfig);
$app->bootstrap();
$app->run();
