<?php

use App\Support\Whatsapp;

it('normalizes indonesian whatsapp numbers to the 62 prefix', function (string $input, ?string $expected) {
    expect(Whatsapp::normalize($input))->toBe($expected);
})->with([
    ['081234567890', '6281234567890'],
    ['+62 812-3456-7890', '6281234567890'],
    ['6281234567890', '6281234567890'],
    ['812 3456 7890', '6281234567890'],
    ['0812 3456 7890', '6281234567890'],
]);

it('rejects invalid whatsapp numbers', function (?string $input) {
    expect(Whatsapp::normalize($input))->toBeNull()
        ->and(Whatsapp::isValid($input))->toBeFalse();
})->with([
    'empty' => '',
    'letters only' => 'abc',
    'too short' => '0812',
    'invalid country prefix' => '1234567890',
]);

it('builds wa.me links only for valid numbers', function () {
    expect(Whatsapp::link('0812-3456-7890'))->toBe('https://wa.me/6281234567890')
        ->and(Whatsapp::link('abc'))->toBeNull();
});
