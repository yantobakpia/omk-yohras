<?php

namespace App\Support;

use Carbon\Carbon;

class IdDate
{
    public const DATE = 'd F Y';

    public static function format(\DateTimeInterface|string|null $date, string $format = self::DATE): string
    {
        if ($date === null || $date === '') {
            return '';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}
