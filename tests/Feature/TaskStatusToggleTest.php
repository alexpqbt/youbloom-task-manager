<?php

use App\Enums\TaskStatus;
use App\Models\Task;

test('toggling a pending task marks it completed', function () {
    $task = Task::factory()->pending()->create();

    $this->patch(route('tasks.status.toggle', $task));

    expect($task->fresh()->status)->toBe(TaskStatus::Completed);
});

test('toggling a completed task marks it pending', function () {
    $task = Task::factory()->completed()->create();

    $this->patch(route('tasks.status.toggle', $task));

    expect($task->fresh()->status)->toBe(TaskStatus::Pending);
});

test('toggle redirects back preserving the query string', function () {
    $task = Task::factory()->create();
    $from = route('tasks.index', ['status' => 'pending', 'page' => 2]);

    $this->from($from)
        ->patch(route('tasks.status.toggle', $task))
        ->assertRedirect($from);
});

test('toggle flashes a toast message with the new status', function () {
    $pending = Task::factory()->pending()->create();
    $completed = Task::factory()->completed()->create();

    $this->from(route('tasks.index'))
        ->patch(route('tasks.status.toggle', $pending))
        ->assertSessionHas('toast', 'Task marked as Completed.')
        ->assertSessionMissing('success');

    $this->from(route('tasks.index'))
        ->patch(route('tasks.status.toggle', $completed))
        ->assertSessionHas('toast', 'Task marked as Pending.');
});

test('toast message renders as a toast, not an alert', function () {
    $task = Task::factory()->pending()->create();

    $this->from(route('tasks.index'))
        ->followingRedirects()
        ->patch(route('tasks.status.toggle', $task))
        ->assertSee('toast-body', false)
        ->assertSee('Task marked as Completed.')
        ->assertDontSee('alert-success', false);
});

test('json toggle returns the re-rendered task row and toast', function () {
    $task = Task::factory()->pending()->create(['title' => 'Write report']);

    $response = $this->patchJson(route('tasks.status.toggle', $task), ['reorderable' => true])
        ->assertOk()
        ->assertJsonPath('message', 'Task marked as Completed.')
        ->assertSessionMissing('toast');

    expect($task->fresh()->status)->toBe(TaskStatus::Completed);
    expect($response->json('task'))
        ->toContain('data-id="'.$task->id.'"')
        ->toContain('<del>Write report</del>')
        ->toContain('Mark pending')
        ->toContain('js-drag-handle');
    expect($response->json('toast'))
        ->toContain('toast-body')
        ->toContain('Task marked as Completed.');
});

test('json toggle omits the drag handle when the list is not reorderable', function () {
    $task = Task::factory()->completed()->create();

    $response = $this->patchJson(route('tasks.status.toggle', $task))->assertOk();

    expect($response->json('task'))
        ->toContain('Mark completed')
        ->not->toContain('js-drag-handle');
});

test('json toggle of a missing task returns 404', function () {
    $this->patchJson(route('tasks.status.toggle', 999))->assertNotFound();
});

test('toggling a missing task returns 404', function () {
    $this->patch(route('tasks.status.toggle', 999))->assertNotFound();
});

test('list renders a toggle form for a pending task', function () {
    $task = Task::factory()->pending()->create();

    $this->get(route('tasks.index'))
        ->assertSee('action="'.route('tasks.status.toggle', $task).'"', false)
        ->assertSee('btn btn-sm btn-outline-success', false)
        ->assertSee('Mark completed')
        ->assertDontSee('Mark pending');
});

test('list renders a toggle form for a completed task', function () {
    $task = Task::factory()->completed()->create();

    $this->get(route('tasks.index'))
        ->assertSee('action="'.route('tasks.status.toggle', $task).'"', false)
        ->assertSee('btn btn-sm btn-outline-secondary', false)
        ->assertSee('Mark pending')
        ->assertDontSee('Mark completed');
});
