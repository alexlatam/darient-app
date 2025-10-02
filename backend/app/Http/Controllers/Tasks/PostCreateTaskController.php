<?php

namespace App\Http\Controllers\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\CreateTaskRequest;
use Core\Tasks\Application\Create\CreateTaskUseCase;
use Core\Tasks\Application\Create\TaskDto;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class PostCreateTaskController extends Controller
{
    public function __construct(private readonly CreateTaskUseCase $useCase) {}

    public function __invoke(CreateTaskRequest $request): JsonResponse
    {
        try {
            $dto = new TaskDto(
                id: $request->input('id'),
                userid: auth()->user()->id,
                username: auth()->user()->name,
                userlastname: auth()->user()->lastname,
                useremail: auth()->user()->email,
                title: $request->input('title'),
                content: $request->input('content'),
                isCompleted: $request->input('is_completed'),
            );
            $this->useCase->execute($dto);

            return new JsonResponse(status: Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return new JsonResponse(
                data: ['error' => $e->getMessage()],
                status: Response::HTTP_BAD_REQUEST
            );
        }
    }
}
