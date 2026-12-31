<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum EvaluationCategory: string implements HasLabel
{
    case Activity = 'activity';
    case Management = 'management';
    case Service = 'service';
    case Communication = 'communication';
    case Facilities = 'facilities';
    case General = 'general';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Activity => 'Kegiatan OMK',
            self::Management => 'Kepengurusan',
            self::Service => 'Pelayanan',
            self::Communication => 'Komunikasi',
            self::Facilities => 'Fasilitas',
            self::General => 'Saran umum',
            self::Other => 'Lainnya',
        };
    }

    public function getLabel(): ?string
    {
        return $this->label();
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
}
