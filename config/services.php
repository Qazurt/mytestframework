<?php

use Framework\Http\Kernel;
use League\Container\Container;
use League\Container\Argument\Literal\StringArgument;
use Framework\Routing\Router;
use Framework\Routing\RouterInterface;
use Framework\Controller\AbstractController;
use Symfony\Component\Dotenv\Dotenv;

$dotenv = new Dotenv();
$dotenv->bootenv(BASE_DIR . '/.env');

// Application parameters

$routes = include BASE_DIR . '/routes/web.php';

// Application services

$container = new Container();

$container->delegate(
    new League\Container\ReflectionContainer()
);

$container->add('APP_ENV', new StringArgument(getenv('APP_ENV')));

$container->add(RouterInterface::class, Router::class)
    ->setShared(true);

$container->extend(RouterInterface::class)
    ->addMethodCall('setRoutes', [$routes]);

$container->add(Kernel::class)
    ->addArgument(RouterInterface::class)
    ->addArgument($container)
    ->setShared(true);

$container->addShared('twig-loader', \Twig\Loader\FilesystemLoader::class)
    ->addArgument('views');
$container->addShared('twig', \Twig\Environment::class)
    ->addArgument('twig-loader');

$container->inflector(AbstractController::class)
    ->invokeMethod('setContainer', [$container]);

return $container;
