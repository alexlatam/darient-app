<?php

namespace Core\Tasks\Domain;

use Core\Shared\Domain\Entities\User;
use Core\Tasks\Domain\ValueObject\Content;
use Core\Tasks\Domain\ValueObject\Status;
use Core\Tasks\Domain\ValueObject\Title;
use Core\Tasks\Domain\ValueObject\Uuid;

class Task
{
    private function __construct(
        private readonly Uuid $id,
        private readonly User $user,
        private Title $title,
        private Content $content,
        private Status $status,
    ) {}

    public static function create(
        string $id,
        User $user,
        string $title,
        string $content,
        ?int $status
    ): self {
        $status = $status ?? Status::PENDING;

        return new self(
            new Uuid($id),
            $user,
            new Title($title),
            new Content($content),
            new Status($status)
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

    public function status(): bool
    {
        return $this->status->value();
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
        $this->status = new Status(Status::COMPLETED);
    }

    public function pending(): void
    {
        $this->status = new Status(Status::PENDING);
    }

    public function delete(): void
    {
        $this->status = new Status(Status::DELETED);
    }

    public function update(string $title, string $content, ?int $status): void
    {
        $this->setTitle($title);
        $this->setContent($content);

        if (! is_null($status)) {
            $this->status = new Status($status);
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
            'status' => $this->status(),
        ];
    }
}
