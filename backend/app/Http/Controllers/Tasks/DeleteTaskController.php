<?php

namespace App\Http\Controllers\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\FindTaskRequest;
use Core\Tasks\Application\Delete\DeleteTaskUseCase;
use Core\Tasks\Domain\TaskNotOwnerException;
use Illuminate\Http\JsonResponse;

final class DeleteTaskController extends Controller
{
    public function __construct(private readonly DeleteTaskUseCase $useCase) {}

    /**
     * @throws TaskNotOwnerException
     */
    public function __invoke(FindTaskRequest $request, string $taskId): JsonResponse
    {
        $this->useCase->execute($taskId, auth()->user()->id);

        return new JsonResponse(status: 204);
    }
}
