<?php

namespace Tests\Unit\Core\Tasks\Application;

use Core\Tasks\Application\Find\FindTaskUseCase;
use Core\Tasks\Application\Update\CompleteTaskUseCase;
use Core\Tasks\Domain\TaskNotOwnerException;
use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class CompleteTaskUseCaseTest extends TestCase
{
    public function test_execute_completes_task_when_user_is_owner()
    {
        $taskId = Uuid::random()->value();
        $userId = 42;

        $task = $this->createMock(\Core\Tasks\Domain\Task::class);
        $task->method('userId')->willReturn($userId);
        $task->expects($this->once())->method('complete');

        $findTaskUseCase = $this->createMock(FindTaskUseCase::class);
        $findTaskUseCase->expects($this->once())
            ->method('execute')
            ->with($taskId)
            ->willReturn($task);

        $repository = $this->createMock(TaskRepository::class);
        $repository->expects($this->once())
            ->method('save')
            ->with($task);

        $useCase = new CompleteTaskUseCase($repository, $findTaskUseCase);
        $useCase->execute($taskId, $userId);
    }

    public function test_execute_throws_exception_when_user_is_not_owner()
    {
        $taskId = Uuid::random()->value();
        $userId = 42;
        $otherUserId = 99;

        $task = $this->createMock(\Core\Tasks\Domain\Task::class);
        $task->method('userId')->willReturn($otherUserId);
        $task->expects($this->never())->method('complete');

        $findTaskUseCase = $this->createMock(FindTaskUseCase::class);
        $findTaskUseCase->method('execute')->with($taskId)->willReturn($task);

        $repository = $this->createMock(TaskRepository::class);
        $repository->expects($this->never())->method('save');

        $useCase = new CompleteTaskUseCase($repository, $findTaskUseCase);

        $this->expectException(TaskNotOwnerException::class);
        $useCase->execute($taskId, $userId);
    }
}
