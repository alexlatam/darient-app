<?php

namespace Core\Tasks\Domain\ValueObject;

use InvalidArgumentException;

class Content
{
    private const MAX_LENGTH = 1000;

    protected string $value;

    public function __construct(string $value)
    {
        $this->value = trim($value);

        $this->validate();
    }

    public function value(): string
    {
        return (string) $this->value;
    }

    protected function validate(): void
    {
        if (empty($this->value)) {
            throw new InvalidArgumentException('The content cannot be empty.');
        }

        if (strlen($this->value) > self::MAX_LENGTH) {
            throw new InvalidArgumentException('The content cannot be longer than 1000 characters.');
        }
    }
}
