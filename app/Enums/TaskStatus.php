<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Pending = 'pending';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Completed => 'Completed',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'badge-warning',
            self::Completed => 'badge-success',
        };
    }

    public function toggled(): self
    {
        return match ($this) {
            self::Pending => self::Completed,
            self::Completed => self::Pending,
        };
    }
}
