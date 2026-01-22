<?php

namespace Framework\Http;

use Framework\Http\Exceptions\HttpException;
use Framework\Routing\Router;
use League\Container\Container;

class Kernel
{
    private string $appEnv;

    public function __construct(
        private Router $router,
        private Container $container
    ) {
        $this->appEnv = $container->get('APP_ENV');
    }

    public function handle(Request $request): Response
    {
        try
        {
            [$handler, $vars] = $this->router->dispatch($request, $this->container);
            return call_user_func_array($handler, $vars);
        } catch (HttpException $e) {
            createExceptionResponce($e);
        }
    }

    public function createExceptionResponce(Exceptions $e): Response
    {
        if (in_array($this->appEnv, ['local', 'testing'])) {
            throw $e;
        }
        if ($e instanceof HttpException) {
            return new Response($e->getMessage(), $e->getStatusCode());
        }
        return new Response('Internal server error', 500);
    }
}
