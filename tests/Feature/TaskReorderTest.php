<?php

use App\Models\Task;

test('reorder assigns the original positions in the submitted order', function () {
    $first = Task::factory()->create(['position' => 3]);
    $second = Task::factory()->create(['position' => 5]);
    $third = Task::factory()->create(['position' => 9]);

    $this->patchJson(route('tasks.reorder'), ['ids' => [$third->id, $first->id, $second->id]])
        ->assertNoContent();

    expect($third->fresh()->position)->toBe(9)
        ->and($first->fresh()->position)->toBe(5)
        ->and($second->fresh()->position)->toBe(3);
});

test('reordered tasks render in the submitted order', function () {
    $first = Task::factory()->create(['title' => 'Alpha task']);
    $second = Task::factory()->create(['title' => 'Bravo task']);
    $third = Task::factory()->create(['title' => 'Charlie task']);

    $this->patchJson(route('tasks.reorder'), ['ids' => [$first->id, $third->id, $second->id]])
        ->assertNoContent();

    $this->get(route('tasks.index'))
        ->assertSeeInOrder(['Alpha task', 'Charlie task', 'Bravo task']);
});

test('reorder keeps positions of tasks that were not submitted', function () {
    $first = Task::factory()->create(['position' => 1]);
    $second = Task::factory()->create(['position' => 2]);
    $other = Task::factory()->create(['position' => 3]);

    $this->patchJson(route('tasks.reorder'), ['ids' => [$second->id, $first->id]])
        ->assertNoContent();

    expect($other->fresh()->position)->toBe(3);
});

test('reorder rejects invalid ids', function (array $payload, string $errorKey) {
    Task::factory()->create();

    $this->patchJson(route('tasks.reorder'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors($errorKey);
})->with([
    'missing ids' => [[], 'ids'],
    'empty ids' => [['ids' => []], 'ids'],
    'non-integer id' => [['ids' => ['abc']], 'ids.0'],
    'non-existent id' => [['ids' => [9999]], 'ids.0'],
    'duplicate ids' => [['ids' => [1, 1]], 'ids.0'],
    'associative ids' => [['ids' => ['a' => 1]], 'ids'],
    'numeric string duplicate' => [['ids' => [1, '1']], 'ids.0'],
]);

test('reorder rejects more than 100 ids', function () {
    $this->patchJson(route('tasks.reorder'), ['ids' => range(1, 101)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('ids');
});
