<?php

namespace Core\Tasks\Application\Update;

use Core\Tasks\Application\Find\FindTaskUseCase;
use Core\Tasks\Domain\TaskNotOwnerException;
use Core\Tasks\Domain\TaskRepository;

readonly class CompleteTaskUseCase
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

        $task->complete();

        $this->repository->save($task);
    }
}
