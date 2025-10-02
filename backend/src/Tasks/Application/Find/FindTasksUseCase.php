<?php

namespace Core\Tasks\Application\Find;

use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Domain\Tasks;

readonly class FindTasksUseCase
{
    public function __construct(private TaskRepository $repository) {}

    public function execute(): Tasks
    {
        return $this->repository->all();
    }
}
