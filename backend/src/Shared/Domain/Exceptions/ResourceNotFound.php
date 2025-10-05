<?php

namespace Core\Shared\Domain\Exceptions;

class ResourceNotFound extends BaseException
{
    protected int $statusCode = 404;
}
