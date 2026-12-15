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
            <form method="POST" action="{{ route('tasks.status.toggle', $task) }}" class="d-inline js-status-toggle">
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
