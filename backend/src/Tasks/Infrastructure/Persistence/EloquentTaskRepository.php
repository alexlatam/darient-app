<?php

namespace Core\Tasks\Infrastructure\Persistence;

use App\Models\Task as EloquentTask;
use Core\Shared\Domain\Entities\User;
use Core\Tasks\Domain\Task;
use Core\Tasks\Domain\TaskRepository;
use Core\Tasks\Domain\Tasks;
use Core\Tasks\Domain\ValueObject\Uuid;

class EloquentTaskRepository implements TaskRepository
{
    public function all(): Tasks
    {
        $tasksDB = EloquentTask::all();

        $tasks = new Tasks;
        if ($tasksDB->isEmpty()) {
            return $tasks;
        }

        foreach ($tasksDB as $task) {
            $taskEntity = $this->toTaskEntity($task);
            $tasks->add($taskEntity);
        }

        return $tasks;
    }

    public function find(Uuid $id): ?Task
    {
        $task = EloquentTask::where('id', $id->value())->first();

        if (! $task) {
            return null;
        }

        return $this->toTaskEntity($task);
    }

    public function save(Task $task): void
    {
        EloquentTask::updateOrCreate(
            ['id' => $task->id()],
            [
                'title' => $task->title(),
                'content' => $task->content(),
                'is_completed' => $task->isCompleted(),
                'user_id' => $task->userId(),
            ]
        );
    }

    public function delete(Task $task): void
    {
        EloquentTask::where('id', $task->id())->delete();
    }

    private function toTaskEntity(mixed $task): Task
    {
        $user = $task->user;

        $userEntity = User::create(
            $user['id'],
            $user['name'],
            $user['lastname'],
            $user['email']
        );

        return Task::create(
            $task->id,
            $userEntity,
            $task->title,
            $task->content,
            $task->is_completed
        );
    }
}
