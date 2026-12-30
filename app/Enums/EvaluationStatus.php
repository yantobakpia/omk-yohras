<?php

namespace App\Enums;

enum EvaluationStatus: string
{
    case New = 'new';
    case InReview = 'in_review';
    case Done = 'done';
    case Spam = 'spam';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Baru',
            self::InReview => 'Sedang ditinjau',
            self::Done => 'Selesai',
            self::Spam => 'Spam',
            self::Archived => 'Diarsipkan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::New => 'info',
            self::InReview => 'warning',
            self::Done => 'success',
            self::Spam => 'danger',
            self::Archived => 'gray',
        };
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
     * @return array<string, string>
     */
    public static function colorMap(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->color()])
            ->all();
    }
}
