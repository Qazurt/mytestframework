<?php

namespace Framework\Controller;

use Psr\Container\ContainerInterface;
use Framework\Http\Response;

abstract class AbstractController
{
    protected ?ContainerInterface $container = null;

    public function setContainer(ContainerInterface $container): void
    {
        $this->container = $container;
    }

    public function render(string $view, array $parameters = [], Response $response = null): Response
    {
        $twig = $this->container->get('twig');
        $content = $twig->render($view, $parameters);
        $response ??= new Response();
        $response->setContent($content);
        return $response;
    }
}
