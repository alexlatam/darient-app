<?php

namespace Core\Shared\Domain\Entities;

use Core\Shared\Domain\ValueObjects\UserEmail;
use Core\Shared\Domain\ValueObjects\UserId;
use Core\Shared\Domain\ValueObjects\UserLastName;
use Core\Shared\Domain\ValueObjects\UserName;

class User
{
    private function __construct(
        private readonly UserId $id,
        private UserName $name,
        private UserLastName $lastname,
        private UserEmail $email
    ) {}

    public static function create(
        int $id,
        string $name,
        string $lastname,
        string $email
    ): self {
        return new self(
            new UserId($id),
            new UserName($name),
            new UserLastName($lastname),
            new UserEmail($email)
        );
    }

    public function getId(): int
    {
        return $this->id->value();
    }

    public function getName(): string
    {
        return $this->name->value();
    }

    public function getLastName(): string
    {
        return $this->lastname->value();
    }

    public function getEmail(): string
    {
        return $this->email->value();
    }

    public function setName(string $name): void
    {
        $this->name = new UserName($name);
    }

    public function setLastName(string $lastname): void
    {
        $this->lastname = new UserLastName($lastname);
    }

    public function setEmail(string $email): void
    {
        $this->email = new UserEmail($email);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'name' => $this->getName(),
            'lastname' => $this->getLastName(),
            'email' => $this->getEmail(),
        ];
    }
}
