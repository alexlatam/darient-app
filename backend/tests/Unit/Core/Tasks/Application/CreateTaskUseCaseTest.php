<?php

namespace Tests\Unit\Core\Tasks\Application;

use Core\Tasks\Application\Create\CreateTaskUseCase;
use Core\Tasks\Application\Create\TaskDto;
use Core\Tasks\Domain\Task;
use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class CreateTaskUseCaseTest extends TestCase
{
    public function test_execute_saves_task()
    {
        $dto = new TaskDto(
            id: Uuid::random()->value(),
            userid: 10,
            username: 'John',
            userlastname: 'Doe',
            useremail: 'john@example.com',
            title: 'Test Task',
            content: 'Task content',
            isCompleted: false
        );

        $mockRepository = $this->createMock(TaskRepository::class);
        $mockRepository->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Task::class));

        $useCase = new CreateTaskUseCase($mockRepository);

        $useCase->execute($dto);
    }
}
