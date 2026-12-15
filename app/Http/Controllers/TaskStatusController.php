<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;

class TaskStatusController extends Controller
{
    public function __invoke(Task $task): RedirectResponse
    {
        $task->update(['status' => $task->status->toggled()]);

        return back()->with('toast', 'Task marked as '.$task->status->label().'.');
    }
}
