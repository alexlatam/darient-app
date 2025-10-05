<?php

namespace Core\Shared\Domain\Exceptions;

use Exception;

class BaseException extends Exception
{
    protected int $statusCode;

    public function __construct(string $message)
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
