<?php

namespace App\Enums;

enum TaskPriority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Low',
            self::MEDIUM => 'Medium',
            self::HIGH => 'High',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::LOW => 'bg-slate-100 text-slate-700 border border-slate-300',
            self::MEDIUM => 'bg-yellow-100 text-yellow-800 border border-yellow-300',
            self::HIGH => 'bg-rose-100 text-rose-800 border border-rose-300',
        };
    }
}
