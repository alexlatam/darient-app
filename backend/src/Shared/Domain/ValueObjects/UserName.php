<?php

namespace Core\Shared\Domain\ValueObjects;

class UserName
{
    private string $name;

    public function __construct(string $name)
    {
        if (empty($name)) {
            throw new \InvalidArgumentException('User name cannot be empty');
        }
        if (strlen($name) > 50) {
            throw new \InvalidArgumentException('User name cannot exceed 50 characters');
        }
        $this->name = $name;
    }

    public function value(): string
    {
        return $this->name;
    }
}
