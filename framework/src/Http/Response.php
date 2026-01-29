<?php

namespace Framework\Http;

class Response
{
    public function __construct(
        private string $content = '',
        private int $statusCode = 200,
        private array $headers = []
    ) {
    }

    public function send(): void
    {
        http_response_code($this->statusCode);
        echo $this->content;
    }

    public function setContent($content): self
    {
        $this->content = $content;
        return $this;
    }
}
