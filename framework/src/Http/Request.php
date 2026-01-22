<?php

namespace Framework\Http;

class Request
{
    /**
     * @param array<int,mixed> $getParams
     * @param array<int,mixed> $postData
     * @param array<int,mixed> $cookies
     * @param array<int,mixed> $files
     * @param array<int,mixed> $server
     */
    public function __construct(
        private readonly array $getParams,
        private readonly array $postData,
        private readonly array $cookies,
        private readonly array $files,
        private readonly array $server,
    ) {
    }

    public static function createFromGlobals(): static
    {
        return new static($_GET, $_POST, $_COOKIE, $_FILES, $_SERVER);
    }

    public function getMethod(): string
    {
        return $this->server['REQUEST_METHOD'];
    }

    public function getPath(): string
    {
        $path = explode('?', $this->server['REQUEST_URI']);
        return $path[0];
    }
}
