<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskStatusController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tasks');

Route::resource('tasks', TaskController::class)->except('show');

Route::patch('tasks/{task}/status', TaskStatusController::class)->name('tasks.status.toggle');
