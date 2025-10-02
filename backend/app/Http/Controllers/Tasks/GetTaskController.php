<?php

namespace App\Http\Controllers\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\FindTaskRequest;
use App\Http\Resources\Tasks\TaskResource;
use Core\Tasks\Application\Find\FindTaskUseCase;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class GetTaskController extends Controller
{
    public function __construct(private readonly FindTaskUseCase $useCase) {}

    public function __invoke(FindTaskRequest $request, string $taskId): JsonResponse
    {
        try {
            $task = $this->useCase->execute($taskId);

            return response()->json([
                'data' => new TaskResource($task->toArray()),
            ], Response::HTTP_OK);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], Response::HTTP_NOT_FOUND);
        }
    }
}
