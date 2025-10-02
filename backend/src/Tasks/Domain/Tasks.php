<?php

namespace Core\Tasks\Domain;

use Core\Tasks\Domain\ValueObject\Uuid;

class Tasks
{
    private array $tasks = [];

    public function add(Task $task): void
    {
        $this->tasks[] = $task;
    }

    public function get(Uuid $id): ?Task
    {
        foreach ($this->tasks as $task) {
            if ($task->id() === $id->value()) {
                return $task;
            }
        }

        return null;
    }

    public function all(): array
    {
        return $this->tasks;
    }

    public function isEmpty(): bool
    {
        return empty($this->tasks);
    }

    public function total(): int
    {
        return count($this->tasks);
    }

    public function clear(): void
    {
        $this->tasks = [];
    }

    public function toArray(): array
    {
        return array_map(fn (Task $task) => $task->toArray(), $this->tasks);
    }
}
