<?php

namespace Core\Tasks\Application\Create;

use Core\Shared\Domain\Entities\User;
use Core\Tasks\Domain\Task;
use Core\Tasks\Domain\TaskRepository;

final readonly class CreateTaskUseCase
{
    public function __construct(private TaskRepository $repository) {}

    public function execute(TaskDto $dto): void
    {
        $user = User::create(
            $dto->userid,
            $dto->username,
            $dto->userlastname,
            $dto->useremail
        );

        $task = Task::create(
            $dto->id,
            $user,
            $dto->title,
            $dto->content,
            $dto->isCompleted
        );

        $this->repository->save($task);
    }
}
