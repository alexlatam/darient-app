<?php

namespace Core\Shared\Domain\ValueObjects;

class UserLastName
{
    private string $lastname;

    public function __construct(string $lastname)
    {
        if (empty($lastname)) {
            throw new \InvalidArgumentException('User last name cannot be empty');
        }
        if (strlen($lastname) > 50) {
            throw new \InvalidArgumentException('User last name cannot exceed 50 characters');
        }
        $this->lastname = $lastname;
    }

    public function value(): string
    {
        return $this->lastname;
    }
}
