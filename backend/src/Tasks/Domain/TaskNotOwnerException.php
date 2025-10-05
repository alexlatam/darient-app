<?php

namespace Core\Tasks\Domain;

use Core\Shared\Domain\Exceptions\BaseException;

class TaskNotOwnerException extends BaseException
{
    protected int $statusCode = 403;
}
