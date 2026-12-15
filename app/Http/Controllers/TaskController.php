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
    public function index(Request $request): View|RedirectResponse
    {
        $search = $request->query('search');
        $search = is_string($search) ? $search : '';
        $status = $request->query('status');
        $status = is_string($status) ? TaskStatus::tryFrom($status) : null;

        $tasks = Task::query()->search($search)->withStatus($status)->ordered()->paginate(10)->withQueryString();

        if ($tasks->isEmpty() && $tasks->currentPage() > 1) {
            return redirect($tasks->url($tasks->lastPage()));
        }

        return view('tasks.index', [
            'tasks' => $tasks,
            'search' => $search,
            'status' => $status,
            'statuses' => TaskStatus::cases(),
            'isReorderable' => $search === '' && $status === null,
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

        return redirect()->route('tasks.index')->with('toast', 'Task created.');
    }

    public function edit(Task $task): View
    {
        $returnUrl = old('return_url', url()->previous());

        return view('tasks.edit', [
            'task' => $task,
            'returnUrl' => is_string($returnUrl) && $this->isTaskListUrl($returnUrl) ? $returnUrl : route('tasks.index'),
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->validated());

        $returnUrl = $request->input('return_url');
        $returnUrl = is_string($returnUrl) && $this->isTaskListUrl($returnUrl) ? $returnUrl : route('tasks.index');

        return redirect($returnUrl)->with('toast', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return back()->with('toast', 'Task deleted.');
    }

    private function isTaskListUrl(string $url): bool
    {
        $indexUrl = route('tasks.index');

        return $url === $indexUrl || str_starts_with($url, $indexUrl.'?');
    }
}
