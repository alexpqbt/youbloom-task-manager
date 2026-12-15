<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskStatusController extends Controller
{
    /**
     * Toggle the task status. JSON requests receive the re-rendered task row and toast
     * so the list updates without a page reload; other requests are redirected back.
     */
    public function __invoke(Request $request, Task $task): RedirectResponse|JsonResponse
    {
        $task->update(['status' => $task->status->toggled()]);

        $message = 'Task marked as '.$task->status->label().'.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'task' => view('tasks._task', [
                    'task' => $task,
                    'isReorderable' => $request->boolean('reorderable'),
                ])->render(),
                'toast' => view('partials.toast-message', ['message' => $message])->render(),
            ]);
        }

        return back()->with('toast', $message);
    }
}
