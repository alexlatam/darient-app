<?php

namespace Core\Tasks\Infrastructure\Providers;

use Core\Tasks\Application\Create\CreateTaskUseCase;
use Core\Tasks\Application\Find\FindTasksUseCase;
use Core\Tasks\Application\Find\FindTaskUseCase;
use Core\Tasks\Application\Update\CompleteTaskUseCase;
use Core\Tasks\Application\Update\DeleteTaskUseCase;
use Core\Tasks\Application\Update\UpdateTaskUseCase;
use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Infrastructure\Persistence\EloquentTaskRepository;
use Illuminate\Support\ServiceProvider;

class TaskProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->when(CreateTaskUseCase::class)->needs(TaskRepository::class)->give(EloquentTaskRepository::class);
        $this->app->when(UpdateTaskUseCase::class)->needs(TaskRepository::class)->give(EloquentTaskRepository::class);
        $this->app->when(DeleteTaskUseCase::class)->needs(TaskRepository::class)->give(EloquentTaskRepository::class);
        $this->app->when(FindTaskUseCase::class)->needs(TaskRepository::class)->give(EloquentTaskRepository::class);
        $this->app->when(FindTasksUseCase::class)->needs(TaskRepository::class)->give(EloquentTaskRepository::class);
        $this->app->when(CompleteTaskUseCase::class)->needs(TaskRepository::class)->give(EloquentTaskRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
