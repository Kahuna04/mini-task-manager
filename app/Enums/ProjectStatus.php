<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case ACTIVE = 'active';
    case COMPLETED = 'completed';
    case ARCHIVED = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::COMPLETED => 'Completed',
            self::ARCHIVED => 'Archived',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::ACTIVE => 'bg-emerald-100 text-emerald-800 border border-emerald-300',
            self::COMPLETED => 'bg-blue-100 text-blue-800 border border-blue-300',
            self::ARCHIVED => 'bg-gray-100 text-gray-800 border border-gray-300',
        };
    }
}
