<?php

use App\Http\Controllers\Tasks\DeleteTaskController;
use App\Http\Controllers\Tasks\GetTaskController;
use App\Http\Controllers\Tasks\GetTasksController;
use App\Http\Controllers\Tasks\PatchUpdateTaskController;
use App\Http\Controllers\Tasks\PostCreateTaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('tasks')->group(function () {
    Route::get('/{task_id}', GetTaskController::class);
    Route::get('/', GetTasksController::class);
    Route::post('/', PostCreateTaskController::class);
    Route::patch('/{task_id}', PatchUpdateTaskController::class);
    Route::delete('/{task_id}', DeleteTaskController::class);
});
