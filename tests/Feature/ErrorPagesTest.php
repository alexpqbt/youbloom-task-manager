<?php

use Illuminate\Support\Facades\Route;

test('unknown task url renders the custom 404 page', function () {
    $this->get(route('tasks.edit', 999))
        ->assertNotFound()
        ->assertSee('The task or page you are looking for does not exist.')
        ->assertSee('Back to tasks')
        ->assertSee(route('tasks.index'));
});

test('419 renders the custom page', function () {
    Route::get('/_test/419', fn () => abort(419));

    $this->get('/_test/419')
        ->assertStatus(419)
        ->assertSee('Your session expired. Please go back and try again.')
        ->assertSee('Back to tasks')
        ->assertSee(route('tasks.index'));
});
