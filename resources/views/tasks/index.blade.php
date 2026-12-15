@extends('layouts.app')

@section('title', 'Youbloom Task Manager')

@section('content')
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
                @include('tasks._task')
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
