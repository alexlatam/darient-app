<?php

namespace App\Http\Controllers\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\UpdateTaskRequest;
use Core\Shared\Domain\Exceptions\BaseException;
use Core\Tasks\Application\Update\UpdateTaskDto;
use Core\Tasks\Application\Update\UpdateTaskUseCase;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class PatchUpdateTaskController extends Controller
{
    public function __construct(private readonly UpdateTaskUseCase $useCase) {}

    public function __invoke(UpdateTaskRequest $request, string $taskId): JsonResponse
    {
        try {
            $dto = new UpdateTaskDto(
                id: $taskId,
                userid: auth()->user()->id,
                title: $request->input('title'),
                content: $request->input('content')
            );

            $this->useCase->execute($dto);

            return new JsonResponse(status: Response::HTTP_NO_CONTENT);
        } catch (BaseException $e) {
            return response()->json(
                ['error' => $e->getMessage()],
                $e->getStatusCode()
            );
        }
    }
}
