<?php

namespace Core\Tasks\Domain\ValueObject;

class Status
{
    const PENDING = 0;

    const COMPLETED = 1;

    const DELETED = 2;

    public function __construct(private readonly int $value)
    {
        if (! in_array($this->value, [self::PENDING, self::COMPLETED, self::DELETED])) {
            throw new \InvalidArgumentException('Invalid task status.');
        }
    }

    public function value(): int
    {
        return $this->value;
    }
}
