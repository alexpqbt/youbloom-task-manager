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

test('task list is ordered by position descending', function () {
    Task::factory()->create(['title' => 'Third task', 'position' => 3]);
    Task::factory()->create(['title' => 'First task', 'position' => 1]);
    Task::factory()->create(['title' => 'Second task', 'position' => 2]);

    $this->get(route('tasks.index'))
        ->assertSeeInOrder(['Third task', 'Second task', 'First task']);
});

test('a newly created task appears first on the list', function () {
    Task::factory()->create(['title' => 'Older task']);

    $this->post(route('tasks.store'), ['title' => 'Brand new task', 'status' => 'pending']);

    $this->get(route('tasks.index'))
        ->assertSeeInOrder(['Brand new task', 'Older task']);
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

test('layout has no navbar', function () {
    $this->get(route('tasks.index'))
        ->assertDontSee('navbar-brand', false);
});

test('html in a title is escaped', function () {
    Task::factory()->create(['title' => '<script>alert(1)</script>']);

    $this->get(route('tasks.index'))
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;', false);
});

test('search filters tasks by title case-insensitively', function () {
    Task::factory()->create(['title' => 'Buy Milk']);
    Task::factory()->create(['title' => 'Walk the dog']);

    $this->get(route('tasks.index', ['search' => 'milk']))
        ->assertSee('Buy Milk')
        ->assertDontSee('Walk the dog');
});

test('status filter shows only tasks with that status', function (string $status, string $shown, string $hidden) {
    Task::factory()->pending()->create(['title' => 'Pending one']);
    Task::factory()->completed()->create(['title' => 'Completed one']);

    $this->get(route('tasks.index', ['status' => $status]))
        ->assertSee($shown)
        ->assertDontSee($hidden);
})->with([
    'pending' => ['pending', 'Pending one', 'Completed one'],
    'completed' => ['completed', 'Completed one', 'Pending one'],
]);

test('invalid status filter is ignored', function () {
    Task::factory()->pending()->create(['title' => 'Pending one']);
    Task::factory()->completed()->create(['title' => 'Completed one']);

    $this->get(route('tasks.index', ['status' => 'archived']))
        ->assertSee('Pending one')
        ->assertSee('Completed one');
});

test('array search and status filters are ignored', function (string $param) {
    Task::factory()->pending()->create(['title' => 'Pending one']);
    Task::factory()->completed()->create(['title' => 'Completed one']);

    $this->get(route('tasks.index', [$param => ['x']]))
        ->assertOk()
        ->assertSee('Pending one')
        ->assertSee('Completed one');
})->with(['search', 'status']);

test('empty search is ignored', function () {
    Task::factory()->create(['title' => 'First task']);
    Task::factory()->create(['title' => 'Second task']);

    $this->get(route('tasks.index', ['search' => '']))
        ->assertSee('First task')
        ->assertSee('Second task');
});

test('active filters without matches show the filtered empty state', function () {
    Task::factory()->create(['title' => 'Something']);

    $this->get(route('tasks.index', ['search' => 'nothing-like-this']))
        ->assertSee('No tasks match your filters')
        ->assertSee('<a href="'.route('tasks.index').'" class="alert-link">Clear filters</a>', false)
        ->assertDontSee('No tasks yet');
});

test('task list shows 10 tasks per page', function () {
    foreach (range(1, 11) as $number) {
        Task::factory()->create(['title' => sprintf('Task %02d', $number)]);
    }

    $this->get(route('tasks.index'))
        ->assertSee('Task 11')
        ->assertSee('Task 02')
        ->assertDontSee('Task 01');

    $this->get(route('tasks.index', ['page' => 2]))
        ->assertSee('Task 01')
        ->assertDontSee('Task 02');
});

test('out-of-range page redirects to the last page', function () {
    Task::factory()->count(11)->create();

    $this->get(route('tasks.index', ['page' => 5]))
        ->assertRedirect(route('tasks.index', ['page' => 2]));
});

test('pagination links use bootstrap markup and keep the active filters', function () {
    Task::factory()->pending()->count(11)->create(['title' => 'Pending task']);

    $this->get(route('tasks.index', ['search' => 'pending', 'status' => 'pending']))
        ->assertSee('class="pagination"', false)
        ->assertSee('page-item', false)
        ->assertSee('search=pending', false)
        ->assertSee('status=pending', false)
        ->assertSee('page=2', false);
});

test('filter form renders the current values and a clear link', function () {
    $this->get(route('tasks.index', ['search' => 'milk', 'status' => 'completed']))
        ->assertSee('method="GET"', false)
        ->assertSee('action="'.route('tasks.index').'"', false)
        ->assertSee('name="search"', false)
        ->assertSee('value="milk"', false)
        ->assertSee('name="status"', false)
        ->assertSee('<option value="">All</option>', false)
        ->assertSeeInOrder(['<option value="pending"', '>Pending</option>'], false)
        ->assertDontSee('<option value="pending" selected', false)
        ->assertSee('<option value="completed" selected>Completed</option>', false)
        ->assertSee('<a href="'.route('tasks.index').'" class="btn btn-link">Clear</a>', false);
});

test('unfiltered list is reorderable with drag handles', function () {
    Task::factory()->create();

    $this->get(route('tasks.index'))
        ->assertSee('data-reorder-url="'.route('tasks.reorder').'"', false)
        ->assertSee('js-drag-handle', false)
        ->assertDontSee('Clear filters to reorder');
});

test('active filters disable reordering', function (array $query) {
    Task::factory()->pending()->create(['title' => 'Match me']);

    $this->get(route('tasks.index', $query))
        ->assertSee('Match me')
        ->assertDontSee('data-reorder-url', false)
        ->assertDontSee('js-drag-handle', false)
        ->assertSee('Clear filters to reorder');
})->with([
    'search' => [['search' => 'match']],
    'status' => [['status' => 'pending']],
]);

test('storing a task creates it and redirects with a flash message', function () {
    $this->post(route('tasks.store'), [
        'title' => 'Buy milk',
        'description' => 'Two litres',
        'status' => 'completed',
    ])
        ->assertRedirect(route('tasks.index'))
        ->assertSessionHas('toast', 'Task created.');

    $this->assertDatabaseHas('tasks', [
        'title' => 'Buy milk',
        'description' => 'Two litres',
        'status' => 'completed',
    ]);
});

test('storing a task with invalid input fails on the matching field', function (array $input, string $field) {
    $this->post(route('tasks.store'), $input)->assertSessionHasErrors($field);

    $this->assertDatabaseCount('tasks', 0);
})->with([
    'missing title' => [['status' => 'pending'], 'title'],
    'title too long' => [['title' => str_repeat('a', 256), 'status' => 'pending'], 'title'],
    'description too long' => [['title' => 'Ok', 'description' => str_repeat('a', 5001), 'status' => 'pending'], 'description'],
    'missing status' => [['title' => 'Ok'], 'status'],
    'invalid status' => [['title' => 'Ok', 'status' => 'archived'], 'status'],
]);

test('validation errors use the custom messages', function () {
    $this->post(route('tasks.store'), ['title' => '', 'status' => ''])
        ->assertSessionHasErrors([
            'title' => 'Please give the task a title.',
            'status' => 'Please choose a status.',
        ]);

    $this->post(route('tasks.store'), ['title' => 'Ok', 'status' => 'archived'])
        ->assertSessionHasErrors(['status' => 'Status must be Pending or Completed.']);
});

test('description is stored as null when omitted', function () {
    $this->post(route('tasks.store'), ['title' => 'No details', 'status' => 'pending']);

    expect(Task::firstWhere('title', 'No details')->description)->toBeNull();
});

test('a new task gets position max plus one', function () {
    Task::factory()->create(['position' => 7]);

    $this->post(route('tasks.store'), ['title' => 'Last', 'status' => 'pending']);

    expect(Task::firstWhere('title', 'Last')->position)->toBe(8);
});

test('create page shows the form with pending preselected', function () {
    $this->get(route('tasks.create'))
        ->assertOk()
        ->assertSee('name="title"', false)
        ->assertSee('<textarea', false)
        ->assertSee('name="description"', false)
        ->assertSee('value="pending" checked', false)
        ->assertSee('value="completed"', false)
        ->assertDontSee('value="completed" checked', false)
        ->assertSee('Pending')
        ->assertSee('Completed');
});

test('create form posts to store and cancel links to the list', function () {
    $this->get(route('tasks.create'))
        ->assertSee('action="'.route('tasks.store').'"', false)
        ->assertSee('method="POST"', false)
        ->assertSee('<a href="'.route('tasks.index').'" class="btn btn-link">Cancel</a>', false);
});

test('invalid submission shows errors and keeps the entered values', function () {
    $this->from(route('tasks.create'))
        ->followingRedirects()
        ->post(route('tasks.store'), ['title' => '', 'description' => 'Keep me', 'status' => 'completed'])
        ->assertSee('alert alert-danger', false)
        ->assertSee('Please fix the errors below.')
        ->assertSee('is-invalid')
        ->assertSee('<div class="invalid-feedback">Please give the task a title.</div>', false)
        ->assertSee('Keep me')
        ->assertSee('value="completed" checked', false);
});

test('status error is rendered with invalid-feedback d-block', function () {
    $this->from(route('tasks.create'))
        ->followingRedirects()
        ->post(route('tasks.store'), ['title' => 'Ok', 'status' => 'archived'])
        ->assertSee('<div class="invalid-feedback d-block">Status must be Pending or Completed.</div>', false);
});

test('index has a New Task link to the create page', function () {
    $this->get(route('tasks.index'))
        ->assertSee('href="'.route('tasks.create').'"', false)
        ->assertSee('New Task');
});

test('empty state links to the create page', function () {
    $this->get(route('tasks.index'))
        ->assertSee('No tasks yet')
        ->assertSee('<a href="'.route('tasks.create').'" class="alert-link">Create one</a>', false);
});

test('edit page shows the current values with the status checked', function () {
    $task = Task::factory()->completed()->create(['title' => 'Old title', 'description' => 'Old details']);

    $this->get(route('tasks.edit', $task))
        ->assertOk()
        ->assertSee('value="Old title"', false)
        ->assertSee('Old details')
        ->assertSee('value="completed" checked', false)
        ->assertDontSee('value="pending" checked', false);
});

test('edit form puts to update and cancel links to the list', function () {
    $task = Task::factory()->create();

    $this->get(route('tasks.edit', $task))
        ->assertSee('action="'.route('tasks.update', $task).'"', false)
        ->assertSee('<input type="hidden" name="_method" value="PUT">', false)
        ->assertSee('<a href="'.route('tasks.index').'" class="btn btn-link">Cancel</a>', false);
});

test('updating a task persists changes and redirects with a flash message', function () {
    $task = Task::factory()->pending()->create();

    $this->put(route('tasks.update', $task), [
        'title' => 'New title',
        'description' => 'New details',
        'status' => 'completed',
    ])
        ->assertRedirect(route('tasks.index'))
        ->assertSessionHas('toast', 'Task updated.');

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'title' => 'New title',
        'description' => 'New details',
        'status' => 'completed',
    ]);
});

test('edit page carries the originating list url into the form and cancel link', function () {
    $task = Task::factory()->create();
    $listUrl = route('tasks.index', ['page' => 2, 'status' => 'pending']);

    $this->from($listUrl)->get(route('tasks.edit', $task))
        ->assertSee('name="return_url" value="'.e($listUrl).'"', false)
        ->assertSee('href="'.e($listUrl).'" class="btn btn-link">Cancel', false);
});

test('edit page ignores a referer that is not the task list', function () {
    $task = Task::factory()->create();

    $this->from('https://evil.example/tasks?page=2')->get(route('tasks.edit', $task))
        ->assertSee('name="return_url" value="'.e(route('tasks.index')).'"', false);
});

test('updating a task redirects to the originating list url', function () {
    $task = Task::factory()->pending()->create();
    $listUrl = route('tasks.index', ['page' => 2, 'status' => 'pending']);

    $this->put(route('tasks.update', $task), [
        'title' => 'New title',
        'status' => 'completed',
        'return_url' => $listUrl,
    ])
        ->assertRedirect($listUrl)
        ->assertSessionHas('toast', 'Task updated.');
});

test('updating a task falls back to the list for a foreign return url', function (string $returnUrl) {
    $task = Task::factory()->pending()->create();

    $this->put(route('tasks.update', $task), [
        'title' => 'New title',
        'status' => 'completed',
        'return_url' => $returnUrl,
    ])->assertRedirect(route('tasks.index'));
})->with([
    'external host' => 'https://evil.example/tasks?page=2',
    'protocol relative' => '//evil.example',
    'javascript scheme' => 'javascript:alert(1)',
    'lookalike path' => 'http://localhost/tasks-evil',
]);

test('a failed update keeps the return url for the next attempt', function () {
    $task = Task::factory()->pending()->create();
    $listUrl = route('tasks.index', ['page' => 3]);

    $this->from(route('tasks.edit', $task))
        ->put(route('tasks.update', $task), ['title' => '', 'status' => 'pending', 'return_url' => $listUrl])
        ->assertSessionHasErrors('title')
        ->assertSessionHasInput('return_url', $listUrl);
});

test('edit page after a failed update keeps a valid return url and rejects a foreign one', function () {
    $task = Task::factory()->create();
    $listUrl = route('tasks.index', ['page' => 3]);

    $this->withSession(['_old_input' => ['return_url' => $listUrl]])->get(route('tasks.edit', $task))
        ->assertSee('name="return_url" value="'.e($listUrl).'"', false);

    $this->withSession(['_old_input' => ['return_url' => 'javascript:alert(1)']])->get(route('tasks.edit', $task))
        ->assertDontSee('javascript:alert', false)
        ->assertSee('href="'.e(route('tasks.index')).'" class="btn btn-link">Cancel', false);
});

test('updating a task with invalid input fails and leaves it unchanged', function (array $input, string $field) {
    $task = Task::factory()->pending()->create(['title' => 'Original', 'description' => 'Original details']);

    $this->put(route('tasks.update', $task), $input)->assertSessionHasErrors($field);

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'title' => 'Original',
        'description' => 'Original details',
        'status' => 'pending',
    ]);
})->with([
    'missing title' => [['status' => 'completed'], 'title'],
    'title too long' => [['title' => str_repeat('a', 256), 'status' => 'completed'], 'title'],
    'description too long' => [['title' => 'Ok', 'description' => str_repeat('a', 5001), 'status' => 'completed'], 'description'],
    'missing status' => [['title' => 'Ok'], 'status'],
    'invalid status' => [['title' => 'Ok', 'status' => 'archived'], 'status'],
]);

test('editing or updating a missing task returns 404', function () {
    $this->get(route('tasks.edit', 999))->assertNotFound();
    $this->put(route('tasks.update', 999), ['title' => 'Ok', 'status' => 'pending'])->assertNotFound();
});

test('list item has an edit link', function () {
    $task = Task::factory()->create();

    $this->get(route('tasks.index'))
        ->assertSee('href="'.route('tasks.edit', $task).'"', false);
});

test('list item has a delete button wired to the shared modal', function () {
    $task = Task::factory()->create(['title' => 'Remove me']);

    $this->get(route('tasks.index'))
        ->assertSee('data-toggle="modal"', false)
        ->assertSee('data-target="#deleteTaskModal"', false)
        ->assertSee('data-action="'.route('tasks.destroy', $task).'"', false)
        ->assertSee('data-title="Remove me"', false);
});

test('index renders the delete modal with a spoofed delete form', function () {
    Task::factory()->create();

    $this->get(route('tasks.index'))
        ->assertSee('id="deleteTaskModal"', false)
        ->assertSee('<input type="hidden" name="_method" value="DELETE">', false)
        ->assertSee('name="_token"', false);
});

test('deleting a task removes it and redirects back with a flash message', function () {
    $task = Task::factory()->create();
    $listUrl = route('tasks.index', ['page' => 2]);

    $this->from($listUrl)
        ->delete(route('tasks.destroy', $task))
        ->assertRedirect($listUrl)
        ->assertSessionHas('toast', 'Task deleted.');

    $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
});

test('deleting a missing task returns 404', function () {
    $this->delete(route('tasks.destroy', 999))->assertNotFound();
});
