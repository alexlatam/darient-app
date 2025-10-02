<?php

namespace Core\Tasks\Domain;

use Core\Tasks\Domain\ValueObject\Uuid;

interface TaskRepository
{
    public function all(): Tasks;

    public function find(Uuid $id): ?Task;

    public function save(Task $task): void;

    public function delete(Task $task): void;
}
