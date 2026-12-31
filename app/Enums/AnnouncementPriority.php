<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AnnouncementPriority: string implements HasColor, HasLabel
{
    case Normal = 'normal';
    case Important = 'important';
    case Urgent = 'urgent';

    public function label(): string
    {
        return match ($this) {
            self::Normal => 'Normal',
            self::Important => 'Penting',
            self::Urgent => 'Mendesak',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Normal => 'gray',
            self::Important => 'warning',
            self::Urgent => 'danger',
        };
    }

    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function getColor(): string|array|null
    {
        return $this->color();
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }

    /**
     * Urutan prioritas yang portabel untuk MySQL maupun SQLite.
     */
    public static function orderSql(string $column = 'priority'): string
    {
        return "CASE {$column} WHEN 'urgent' THEN 0 WHEN 'important' THEN 1 ELSE 2 END";
    }
}
