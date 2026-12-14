@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <h1 class="h3 mb-3">Tasks</h1>

    @if ($tasks->isEmpty())
        <div class="alert alert-info">No tasks yet. <a href="{{ route('tasks.create') }}" class="alert-link">Create one</a>.</div>
    @else
        <ul class="list-group" id="task-list">
            @foreach ($tasks as $task)
                @php($completed = $task->status === \App\Enums\TaskStatus::Completed)
                <li class="list-group-item {{ $completed ? 'list-group-item-success' : '' }}" data-id="{{ $task->id }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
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
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary mt-1">Edit</a>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
