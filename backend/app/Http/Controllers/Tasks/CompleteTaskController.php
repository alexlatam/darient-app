<?php

namespace App\Http\Controllers\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\FindTaskRequest;
use Core\Shared\Domain\Exceptions\BaseException;
use Core\Tasks\Application\Update\CompleteTaskUseCase;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class CompleteTaskController extends Controller
{
    public function __construct(private readonly CompleteTaskUseCase $useCase) {}

    public function __invoke(FindTaskRequest $request, string $taskId): JsonResponse
    {
        try {
            $this->useCase->execute($taskId, auth()->user()->id);

            return new JsonResponse(status: Response::HTTP_ACCEPTED);
        } catch (BaseException $e) {
            return new JsonResponse(
                ['error' => $e->getMessage()],
                $e->getStatusCode()
            );
        }
    }
}
