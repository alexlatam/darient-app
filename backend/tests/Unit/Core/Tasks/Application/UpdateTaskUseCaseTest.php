<?php

namespace Tests\Unit\Core\Tasks\Application;

use Core\Tasks\Application\Find\FindTaskUseCase;
use Core\Tasks\Application\Update\UpdateTaskDto;
use Core\Tasks\Application\Update\UpdateTaskUseCase;
use Core\Tasks\Domain\TaskNotOwnerException;
use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class UpdateTaskUseCaseTest extends TestCase
{
    public function test_execute_updates_task_when_user_is_owner()
    {
        $taskId = Uuid::random()->value();
        $dto = new UpdateTaskDto(
            id: $taskId,
            userid: 42,
            title: 'Updated Title',
            content: 'Updated Content'
        );

        $task = $this->createMock(\Core\Tasks\Domain\Task::class);
        $task->method('userId')->willReturn(42);
        $task->method('isCompleted')->willReturn(false);
        $task->expects($this->once())
            ->method('update')
            ->with('Updated Title', 'Updated Content');

        $findTaskUseCase = $this->createMock(FindTaskUseCase::class);
        $findTaskUseCase->expects($this->once())
            ->method('execute')
            ->with($taskId)
            ->willReturn($task);

        $repository = $this->createMock(TaskRepository::class);
        $repository->expects($this->once())
            ->method('save')
            ->with($task);

        $useCase = new UpdateTaskUseCase($repository, $findTaskUseCase);
        $useCase->execute($dto);
    }

    public function test_execute_throws_exception_when_user_is_not_owner()
    {
        $taskId = Uuid::random()->value();
        $dto = new UpdateTaskDto(
            id: $taskId,
            userid: 42,
            title: 'Updated Title',
            content: 'Updated Content'
        );

        $task = $this->createMock(\Core\Tasks\Domain\Task::class);
        $task->method('userId')->willReturn(99);

        $findTaskUseCase = $this->createMock(FindTaskUseCase::class);
        $findTaskUseCase->method('execute')->with($taskId)->willReturn($task);

        $repository = $this->createMock(TaskRepository::class);
        $repository->expects($this->never())->method('save');

        $useCase = new UpdateTaskUseCase($repository, $findTaskUseCase);

        $this->expectException(TaskNotOwnerException::class);
        $useCase->execute($dto);
    }
}
