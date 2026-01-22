<?php

namespace Framework\Http\Exceptions;

use Exception;
use Throwable;

class HttpException extends Exception
{

    private int $statusCode;

    public function __construct(string $message = '', int $statusCode = 400, int  $code = 0, Throwable|null $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->statusCode = $statusCode;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
