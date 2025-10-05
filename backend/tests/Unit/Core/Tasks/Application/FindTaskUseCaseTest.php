<?php

namespace Tests\Unit\Core\Tasks\Application;

use Core\Shared\Domain\Exceptions\ResourceNotFound;
use Core\Tasks\Application\Find\FindTaskUseCase;
use Core\Tasks\Domain\Task;
use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class FindTaskUseCaseTest extends TestCase
{
    public function test_execute_returns_task_when_found()
    {
        $taskId = Uuid::random()->value();
        $task = $this->createMock(Task::class);

        $repository = $this->createMock(TaskRepository::class);
        $repository->expects($this->once())
            ->method('find')
            ->with($this->callback(fn ($uuid) => $uuid instanceof Uuid && (string) $uuid == $taskId))
            ->willReturn($task);

        $useCase = new FindTaskUseCase($repository);

        $result = $useCase->execute($taskId);

        $this->assertSame($task, $result);
    }

    public function test_execute_throws_exception_when_task_not_found()
    {
        $taskId = Uuid::random()->value();

        $repository = $this->createMock(TaskRepository::class);
        $repository->expects($this->once())
            ->method('find')
            ->with($this->callback(fn ($uuid) => $uuid instanceof Uuid && (string) $uuid == $taskId))
            ->willReturn(null);

        $useCase = new FindTaskUseCase($repository);

        $this->expectException(exception: ResourceNotFound::class);
        $this->expectExceptionMessage("Task with id <{$taskId}> not found.");

        $useCase->execute($taskId);
    }
}
