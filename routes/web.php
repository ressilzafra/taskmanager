<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index']);

Route::post('/projects/fetch', [ProjectController::class, 'fetch']);

Route::post('/tasks/fetch', [TaskController::class, 'fetch']);
Route::post('/tasks/add', [TaskController::class, 'add']);
Route::post('/tasks/edit', [TaskController::class, 'edit']);
Route::post('/tasks/sort', [TaskController::class, 'sort_priority']);
Route::get('/tasks/delete/{id}', [TaskController::class, 'delete']);
