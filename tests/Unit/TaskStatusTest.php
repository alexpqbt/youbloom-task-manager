<?php

use App\Enums\TaskStatus;

test('label returns display text', function () {
    expect(TaskStatus::Pending->label())->toBe('Pending')
        ->and(TaskStatus::Completed->label())->toBe('Completed');
});

test('badgeClass returns bootstrap badge class', function () {
    expect(TaskStatus::Pending->badgeClass())->toBe('badge-warning')
        ->and(TaskStatus::Completed->badgeClass())->toBe('badge-success');
});

test('toggled returns the opposite status', function () {
    expect(TaskStatus::Pending->toggled())->toBe(TaskStatus::Completed)
        ->and(TaskStatus::Completed->toggled())->toBe(TaskStatus::Pending);
});
