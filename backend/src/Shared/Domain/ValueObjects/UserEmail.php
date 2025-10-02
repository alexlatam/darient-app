<?php

namespace Core\Shared\Domain\ValueObjects;

class UserEmail
{
    private string $email;

    public function __construct(string $email)
    {
        if (empty($email)) {
            throw new \InvalidArgumentException('User email cannot be empty');
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email format');
        }
        if (strlen($email) > 100) {
            throw new \InvalidArgumentException('User email cannot exceed 100 characters');
        }
        $this->email = $email;
    }

    public function value(): string
    {
        return $this->email;
    }
}
