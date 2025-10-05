<?php

namespace Core\Tasks\Domain;

use Core\Shared\Domain\Entities\User;
use Core\Tasks\Domain\ValueObject\Content;
use Core\Tasks\Domain\ValueObject\Title;
use Core\Tasks\Domain\ValueObject\Uuid;

class Task
{
    private function __construct(
        private readonly Uuid $id,
        private readonly User $user,
        private Title $title,
        private Content $content,
        private int $isCompleted,
    ) {}

    public static function create(
        string $id,
        User $user,
        string $title,
        string $content,
        ?int $isCompleted
    ): self {
        $isCompleted = $isCompleted ?? false;

        return new self(
            new Uuid($id),
            $user,
            new Title($title),
            new Content($content),
            $isCompleted
        );
    }

    public function id(): string
    {
        return $this->id->value();
    }

    public function title(): string
    {
        return $this->title->value();
    }

    public function content(): string
    {
        return $this->content->value();
    }

    public function isCompleted(): bool
    {
        return $this->isCompleted;
    }

    public function setTitle(string $title): void
    {
        $this->title = new Title($title);
    }

    public function setContent(string $content): void
    {
        $this->content = new Content($content);
    }

    public function complete(): void
    {
        $this->isCompleted = true;
    }

    public function update(?string $title, ?string $content): void
    {
        if ($title === null && $content === null) {
            return;
        }

        if ($title !== null) {
            $this->setTitle($title);
        }

        if ($content !== null) {
            $this->setContent($content);
        }
    }

    public function userId(): int
    {
        return $this->user->getId();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id(),
            'user' => $this->user->toArray(),
            'title' => $this->title(),
            'content' => $this->content(),
            'is_completed' => $this->isCompleted(),
        ];
    }
}
