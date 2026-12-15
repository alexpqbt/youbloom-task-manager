@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <h1 class="h3 mb-3">Tasks</h1>

    @php($isFiltering = $search !== '' || $status !== null)

    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" action="{{ route('tasks.index') }}" class="form-inline">
            <input type="text" name="search" value="{{ $search }}" class="form-control mr-2" placeholder="Search title" aria-label="Search title">
            <select name="status" class="form-control mr-2" aria-label="Status">
                <option value="">All</option>
                @foreach ($statuses as $option)
                    <option value="{{ $option->value }}" @selected($status === $option)>{{ $option->label() }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-link">Clear</a>
        </form>
        <a class="btn btn-success" href="{{ route('tasks.create') }}">New Task</a>
    </div>

    @if ($tasks->isEmpty())
        @if ($isFiltering)
            <div class="alert alert-info">No tasks match your filters. <a href="{{ route('tasks.index') }}" class="alert-link">Clear filters</a></div>
        @else
            <div class="alert alert-info">No tasks yet. <a href="{{ route('tasks.create') }}" class="alert-link">Create one</a>.</div>
        @endif
    @else
        @unless ($isReorderable)
            <p class="small text-muted">Clear filters to reorder</p>
        @endunless

        <ul class="list-group" id="task-list" @if ($isReorderable) data-reorder-url="{{ route('tasks.reorder') }}" @endif>
            @foreach ($tasks as $task)
                @php($completed = $task->status === \App\Enums\TaskStatus::Completed)
                <li class="list-group-item {{ $completed ? 'list-group-item-success' : '' }}" data-id="{{ $task->id }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            @if ($isReorderable)
                                <span class="js-drag-handle text-muted mr-2" aria-hidden="true">&#9776;</span>
                            @endif
                            @if ($completed)
                                <span class="text-muted"><del>{{ $task->title }}</del></span>
                            @else
                                <span>{{ $task->title }}</span>
                            @endif
                            @if ($task->description !== null)
                                <p class="task-description small mb-0">{{ Str::limit($task->description, 100) }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="badge {{ $task->status->badgeClass() }}">{{ $task->status->label() }}</span>
                            <div class="small text-muted" title="{{ $task->created_at->format('Y-m-d H:i') }}">{{ $task->created_at->format('M j, Y') }}</div>
                            <form method="POST" action="{{ route('tasks.status.toggle', $task) }}" class="d-inline">
                                @method('PATCH')
                                @csrf
                                @if ($completed)
                                    <button type="submit" class="btn btn-sm btn-outline-secondary mt-1">Mark pending</button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-outline-success mt-1">Mark completed</button>
                                @endif
                            </form>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary mt-1">Edit</a>
                            <button type="button" class="btn btn-sm btn-outline-danger mt-1" data-toggle="modal" data-target="#deleteTaskModal" data-action="{{ route('tasks.destroy', $task) }}" data-title="{{ $task->title }}">Delete</button>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-3">{{ $tasks->links() }}</div>

        <div class="modal fade" id="deleteTaskModal" tabindex="-1" role="dialog" aria-labelledby="deleteTaskModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form method="POST" action="" class="modal-content">
                    @method('DELETE')
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteTaskModalLabel">Delete task</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        Delete "<strong id="deleteTaskTitle"></strong>"? This cannot be undone.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
