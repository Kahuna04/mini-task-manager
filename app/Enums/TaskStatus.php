<?php

namespace App\Enums;

enum TaskStatus: string
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::IN_PROGRESS => 'In Progress',
            self::COMPLETED => 'Completed',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDING => 'bg-amber-100 text-amber-800 border border-amber-300',
            self::IN_PROGRESS => 'bg-sky-100 text-sky-800 border border-sky-300',
            self::COMPLETED => 'bg-emerald-100 text-emerald-800 border border-emerald-300',
        };
    }
}
