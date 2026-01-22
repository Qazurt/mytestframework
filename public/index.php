<?php

use Framework\Http\Kernel;
use Framework\Http\Request;
use Framework\Routing\RouterInterface;

define('BASE_DIR', $_SERVER['DOCUMENT_ROOT']);

require_once BASE_DIR . '/vendor/autoload.php';

$container = require BASE_DIR . '/config/services.php';

$request = Request::createFromGlobals();

/** @var \League\Container\Container $container */
$router = $container->get(RouterInterface::class);
$kernel = $container->get(Kernel::class);

$response = $kernel->handle($request, $router);
$response->send();
