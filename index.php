 <?php

require_once "./app/core/kernel/autoloading.php";
require_once "./app/core/config/config.php";

use Core\Container\Container;
use Core\kernel\Autoloading;
use Core\Router\Router;

session_start();
$GLOBALS['config'] = $config;
Autoloading::initialize();

$router = Container::getInstance(Router::class);
$router->CollectRoutes();
$router->dispatch();