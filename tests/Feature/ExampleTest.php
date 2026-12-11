<?php

test('the root url redirects to the task list', function () {
    $this->get('/')->assertRedirect('/tasks');
});
