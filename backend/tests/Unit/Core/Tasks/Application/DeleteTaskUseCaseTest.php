<?php

namespace Tests\Unit\Core\Tasks\Application;

use Core\Tasks\Application\Find\FindTaskUseCase;
use Core\Tasks\Application\Update\DeleteTaskUseCase;
use Core\Tasks\Domain\TaskNotOwnerException;
use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class DeleteTaskUseCaseTest extends TestCase
{
    public function test_execute_deletes_task_when_user_is_owner()
    {
        $taskId = Uuid::random()->value();
        $userId = 42;

        $task = $this->createMock(\Core\Tasks\Domain\Task::class);
        $task->method('userId')->willReturn($userId);

        $findTaskUseCase = $this->createMock(FindTaskUseCase::class);
        $findTaskUseCase->expects($this->once())
            ->method('execute')
            ->with($taskId)
            ->willReturn($task);

        $repository = $this->createMock(TaskRepository::class);
        $repository->expects($this->once())
            ->method('delete')
            ->with($task);

        $useCase = new DeleteTaskUseCase($repository, $findTaskUseCase);
        $useCase->execute($taskId, $userId);
    }

    public function test_execute_throws_exception_when_user_is_not_owner()
    {
        $taskId = Uuid::random()->value();
        $userId = 42;
        $otherUserId = 99;

        $task = $this->createMock(\Core\Tasks\Domain\Task::class);
        $task->method('userId')->willReturn($otherUserId);

        $findTaskUseCase = $this->createMock(FindTaskUseCase::class);
        $findTaskUseCase->method('execute')->with($taskId)->willReturn($task);

        $repository = $this->createMock(TaskRepository::class);
        $repository->expects($this->never())->method('delete');

        $useCase = new DeleteTaskUseCase($repository, $findTaskUseCase);

        $this->expectException(TaskNotOwnerException::class);
        $useCase->execute($taskId, $userId);
    }
}
