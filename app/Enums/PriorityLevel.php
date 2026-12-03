<?php

namespace App\Enums;

/**
 * Tingkat keparahan untuk dashboard. Prioritas internal P1-P4 tetap dipakai
 * di database dan dipetakan ke label yang lebih mudah dibaca.
 */
enum PriorityLevel: string
{
    case Low = 'Low';
    case Medium = 'Medium';
    case High = 'High';
    case Critical = 'Critical';

    public function label(): string
    {
        return $this->value;
    }

    public function color(): string
    {
        return match ($this) {
            self::Low => '#94A3B8',
            self::Medium => '#2EF08A',
            self::High => '#FBBF24',
            self::Critical => '#F87171',
        };
    }

    public static function fromPriority(Priority|string|null $priority): self
    {
        if (is_string($priority)) {
            $priority = Priority::tryFrom($priority);
        }

        return match ($priority) {
            Priority::P1 => self::Critical,
            Priority::P2 => self::High,
            Priority::P3 => self::Medium,
            Priority::P4 => self::Low,
            null => self::Medium,
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $level): array => [$level->value => $level->label()])
            ->all();
    }
}
