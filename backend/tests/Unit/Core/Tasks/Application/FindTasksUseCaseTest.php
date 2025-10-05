<?php

namespace Tests\Unit\Core\Tasks\Application;

use Core\Tasks\Application\Find\FindTasksUseCase;
use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Domain\Tasks;
use PHPUnit\Framework\TestCase;

class FindTasksUseCaseTest extends TestCase
{
    public function test_execute_returns_all_tasks()
    {
        $tasks = $this->createMock(Tasks::class);

        $repository = $this->createMock(TaskRepository::class);
        $repository->expects($this->once())
            ->method('all')
            ->willReturn($tasks);

        $useCase = new FindTasksUseCase($repository);

        $result = $useCase->execute();

        $this->assertSame($tasks, $result);
    }
}
