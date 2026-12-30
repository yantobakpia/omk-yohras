<?php

namespace App\Support;

class Whatsapp
{
    /**
     * Normalisasi nomor WhatsApp Indonesia menjadi format 62xxxxxxxxxx.
     * Mengembalikan null bila nomor tidak valid.
     */
    public static function normalize(?string $number): ?string
    {
        if ($number === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $number) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        if (! preg_match('/^62[1-9][0-9]{7,12}$/', $digits)) {
            return null;
        }

        return $digits;
    }

    public static function isValid(?string $number): bool
    {
        return self::normalize($number) !== null;
    }

    public static function link(?string $number): ?string
    {
        $normalized = self::normalize($number);

        return $normalized ? "https://wa.me/{$normalized}" : null;
    }
}
