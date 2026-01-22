<?php

namespace Framework\Routing;

use Framework\Http\Request;
use FastRoute\Dispatcher;
use FastRoute\RouteCollector;
use Framework\Http\Exceptions\HttpException;
use League\Container\Container;

use function FastRoute\simpleDispatcher;

class Router implements RouterInterface
{
    private array $routes;

    public function setRoutes(array $routes)
    {
	    $this->routes = $routes;
    }

    public function dispatch(Request $request, Container $container): array
    {
        [$handler, $vars] = $this->getRouteInfo($request);
        if (is_array($handler)) {
            [$containerId, $method] = $handler;
            $handler = [$container->get($containerId), $method];
        }
        return [$handler, $vars];
    }

    private function getRouteInfo(Request $request)
    {
        $dispatcher = simpleDispatcher(function (RouteCollector $collector) {
            foreach ($this->routes as $route) {
                $collector->addRoute(...$route);
            };
        });

        [$isFound, $handler, $vars] = $dispatcher->dispatch($request->getMethod(), $request->getPath());
        if ($isFound === Dispatcher::FOUND) {
            return [$handler, $vars];
        } elseif ($isFound === Dispatcher::NOT_FOUND) {
            throw new HttpException('Not found', 404);
        } elseif ($isFound === Dispatcher::METHOD_NOT_ALLOWED) {
            throw new HttpException('Method not allowed', 405);
        }
    }
}
