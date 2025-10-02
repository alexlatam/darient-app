<?php

namespace Core\Shared\Domain\ValueObjects;

class UserId
{
    private int $id;

    public function __construct(int $id)
    {
        if ($id <= 0) {
            throw new \InvalidArgumentException('User ID must be a positive integer');
        }
        $this->id = $id;
    }

    public function value(): int
    {
        return $this->id;
    }
}
