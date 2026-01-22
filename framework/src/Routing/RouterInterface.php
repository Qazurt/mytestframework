<?php

namespace Framework\Routing;

use Framework\Http\Request;
use League\Container\Container;

interface RouterInterface
{
    public function dispatch(Request $request, Container $container);
    public function setRoutes(array $routes);
}
