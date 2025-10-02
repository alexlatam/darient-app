<?php

namespace Core\Tasks\Application\Delete;

use Core\Tasks\Application\Find\FindTaskUseCase;
use Core\Tasks\Domain\TaskNotOwnerException;
use Core\Tasks\Domain\TaskRepository;

final readonly class DeleteTaskUseCase
{
    public function __construct(
        private TaskRepository $repository,
        private FindTaskUseCase $findTaskUseCase,
    ) {}

    /**
     * @throws TaskNotOwnerException
     */
    public function execute(string $id, int $userId): void
    {
        $task = $this->findTaskUseCase->execute($id);

        if ($task->userId() !== $userId) {
            throw new TaskNotOwnerException('You are not the owner of this task.');
        }

        $this->repository->delete($task);
    }
}
