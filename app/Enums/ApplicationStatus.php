<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case New = 'New';
    case Assigned = 'Assigned';
    case InProgress = 'InProgress';
    case Completed = 'Completed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Новая',
            self::Assigned => 'Назначен мастер',
            self::InProgress => 'В работе',
            self::Completed => 'Завершено',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::New => 'bg-blue-100 text-blue-800 border-blue-200',
            self::Assigned => 'bg-amber-100 text-amber-800 border-amber-200',
            self::InProgress => 'bg-violet-100 text-violet-800 border-violet-200',
            self::Completed => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->allowedTransitions(), true);
    }

    public function allowedTransitions(): array
    {
        return match ($this) {
            self::New => [self::Assigned],
            self::Assigned => [self::InProgress, self::New],
            self::InProgress => [self::Completed],
            self::Completed => [],
        };
    }

    public static function options(): array
    {
        return array_map(
            fn (self $case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }
}