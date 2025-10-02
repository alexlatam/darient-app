<?php

namespace Core\Tasks\Application\Find;

use Core\Tasks\Domain\Task;
use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Domain\ValueObject\Uuid;
use InvalidArgumentException;

final readonly class FindTaskUseCase
{
    public function __construct(private TaskRepository $repository) {}

    public function execute(string $id): Task
    {
        $task = $this->repository->find(new Uuid($id));

        if (is_null($task)) {
            throw new InvalidArgumentException(sprintf('Task with id <%s> not found.', $id));
        }

        return $task;
    }
}
