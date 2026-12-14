<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = TaskStatus::tryFrom($request->string('status')->toString());

        return view('tasks.index', [
            'tasks' => Task::query()->search($search)->withStatus($status)->ordered()->get(),
            'search' => $search,
            'status' => $status,
            'statuses' => TaskStatus::cases(),
        ]);
    }

    public function create(): View
    {
        return view('tasks.create', [
            'task' => new Task(['status' => TaskStatus::Pending]),
        ]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        Task::create($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task created.');
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', ['task' => $task]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return back()->with('success', 'Task deleted.');
    }
}
