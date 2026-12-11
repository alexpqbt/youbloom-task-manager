<?php

use App\Models\Task;
use Illuminate\Support\Str;

test('task list shows title, created date and status label', function () {
    $task = Task::factory()->pending()->create(['title' => 'Write report']);

    $this->get(route('tasks.index'))
        ->assertOk()
        ->assertSee('Write report')
        ->assertSee($task->created_at->format('M j, Y'))
        ->assertSee('Pending');
});

test('task list renders the full timestamp in a title attribute', function () {
    $task = Task::factory()->create();

    $this->get(route('tasks.index'))
        ->assertSee('title="'.$task->created_at->format('Y-m-d H:i').'"', false);
});

test('task list is ordered by position', function () {
    Task::factory()->create(['title' => 'Third task', 'position' => 3]);
    Task::factory()->create(['title' => 'First task', 'position' => 1]);
    Task::factory()->create(['title' => 'Second task', 'position' => 2]);

    $this->get(route('tasks.index'))
        ->assertSeeInOrder(['First task', 'Second task', 'Third task']);
});

test('task items carry data-id inside the task list', function () {
    $task = Task::factory()->create();

    $this->get(route('tasks.index'))
        ->assertSee('id="task-list"', false)
        ->assertSee('data-id="'.$task->id.'"', false);
});

test('status badge uses the status badge class', function () {
    Task::factory()->pending()->create();
    $this->get(route('tasks.index'))->assertSee('badge badge-warning', false);

    Task::query()->delete();

    Task::factory()->completed()->create();
    $this->get(route('tasks.index'))->assertSee('badge badge-success', false);
});

test('completed task is styled and struck through', function () {
    Task::factory()->completed()->create(['title' => 'Done thing']);

    $this->get(route('tasks.index'))
        ->assertSee('list-group-item-success', false)
        ->assertSee('<del>Done thing</del>', false);
});

test('pending task has no completed styling', function () {
    Task::factory()->pending()->create(['title' => 'Open thing']);

    $this->get(route('tasks.index'))
        ->assertDontSee('list-group-item-success', false)
        ->assertDontSee('<del>', false);
});

test('long description is truncated to 100 characters', function () {
    $description = str_repeat('word ', 40);
    Task::factory()->create(['description' => $description]);

    $this->get(route('tasks.index'))
        ->assertSee(Str::limit($description, 100))
        ->assertDontSee($description);
});

test('no description markup when description is null', function () {
    Task::factory()->create(['description' => null]);

    $this->get(route('tasks.index'))->assertDontSee('task-description', false);
});

test('empty list shows the empty state', function () {
    $this->get(route('tasks.index'))
        ->assertOk()
        ->assertSee('No tasks yet');
});

test('navbar brand links to the task list', function () {
    $this->get(route('tasks.index'))
        ->assertSee('<a class="navbar-brand" href="'.route('tasks.index').'">', false);
});

test('html in a title is escaped', function () {
    Task::factory()->create(['title' => '<script>alert(1)</script>']);

    $this->get(route('tasks.index'))
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;', false);
});
