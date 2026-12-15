<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'status'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Task $task): void {
            if ($task->position === null) {
                $task->position = (int) static::max('position') + 1;
            }
        });
    }

    /**
     * Highest position first, so newly created tasks appear at the top.
     *
     * @param  Builder<Task>  $query
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderByDesc('position')->orderByDesc('id');
    }

    /**
     * @param  Builder<Task>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        if ($term === null || $term === '') {
            return;
        }

        $query->whereLike('title', "%{$term}%");
    }

    /**
     * @param  Builder<Task>  $query
     */
    #[Scope]
    protected function withStatus(Builder $query, ?TaskStatus $status): void
    {
        if ($status === null) {
            return;
        }

        $query->where('status', $status);
    }
}
