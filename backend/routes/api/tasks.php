<?php

use App\Http\Controllers\Tasks\CompleteTaskController;
use App\Http\Controllers\Tasks\DeleteTaskController;
use App\Http\Controllers\Tasks\GetTaskController;
use App\Http\Controllers\Tasks\GetTasksController;
use App\Http\Controllers\Tasks\PatchUpdateTaskController;
use App\Http\Controllers\Tasks\PostCreateTaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('tasks')->group(function () {
    Route::get('/{task_id}', GetTaskController::class)->name('tasks.show');
    Route::get('/', GetTasksController::class)->name('tasks.all');
    Route::post('/', PostCreateTaskController::class)->name('tasks.create');
    Route::patch('/{task_id}', PatchUpdateTaskController::class)->name('tasks.update');
    Route::patch('/complete/{task_id}', CompleteTaskController::class)->name('tasks.complete');
    Route::delete('/{task_id}', DeleteTaskController::class)->name('tasks.delete');
});
