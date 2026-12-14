<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskReorderController;
use App\Http\Controllers\TaskStatusController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tasks');

Route::patch('tasks/reorder', TaskReorderController::class)->name('tasks.reorder');

Route::resource('tasks', TaskController::class)->except('show');

Route::patch('tasks/{task}/status', TaskStatusController::class)->name('tasks.status.toggle');
