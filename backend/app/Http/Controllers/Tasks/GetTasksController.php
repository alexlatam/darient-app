<?php

namespace App\Http\Controllers\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Resources\Tasks\TaskResource;
use Core\Tasks\Application\Find\FindTasksUseCase;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class GetTasksController extends Controller
{
    public function __construct(private readonly FindTasksUseCase $useCase) {}

    public function __invoke(): JsonResponse
    {
        $tasks = $this->useCase->execute();

        return response()->json([
            'data' => TaskResource::collection($tasks->toArray()),
        ], Response::HTTP_OK);
    }
}
