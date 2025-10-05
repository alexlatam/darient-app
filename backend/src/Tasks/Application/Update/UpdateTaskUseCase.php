<?php

namespace Core\Tasks\Application\Update;

use Core\Shared\Domain\Exceptions\ResourceNotFound;
use Core\Tasks\Application\Find\FindTaskUseCase;
use Core\Tasks\Domain\TaskNotOwnerException;
use Core\Tasks\Domain\TaskRepository;

readonly class UpdateTaskUseCase
{
    public function __construct(
        private TaskRepository $repository,
        private FindTaskUseCase $findTask
    ) {}

    /**
     * @throws TaskNotOwnerException
     * @throws ResourceNotFound
     */
    public function execute(UpdateTaskDto $dto): void
    {
        $task = $this->findTask->execute($dto->id);

        if ($task->userId() != $dto->userid) {
            throw new TaskNotOwnerException('You are not the owner of this task.');
        }

        $task->update(
            $dto->title,
            $dto->content
        );

        $this->repository->save($task);
    }
}
