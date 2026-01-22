<?php

use Framework\Http\Kernel;
use League\Container\Container;
use Framework\Routing\Router;
use Framework\Routing\RouterInterface;

// Application parameters

$routes = include BASE_DIR . '/routes/web.php';

// Application services

$container = new Container();

$container->delegate(
    new League\Container\ReflectionContainer()
);

$container->add(RouterInterface::class, Router::class)
    ->setShared(true);

$container->extend(RouterInterface::class)
    ->addMethodCall('setRoutes', [$routes]);

$container->add(Kernel::class)
    ->addArgument(RouterInterface::class)
    ->addArgument($container)
    ->setShared(true);

return $container;
