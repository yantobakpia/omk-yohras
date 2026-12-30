<?php

use App\Enums\EvaluationStatus;
use App\Models\Evaluation;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates an evaluation from valid input', function () {
    $response = $this->post(route('public.evaluation.store'), [
        'category' => 'activity',
        'rating' => 4,
        'message' => 'Kegiatan doa bersama berjalan sangat baik.',
    ]);

    $response->assertRedirect(route('public.evaluation'));

    $evaluation = Evaluation::query()->sole();

    expect($evaluation->category->value)->toBe('activity')
        ->and($evaluation->rating)->toBe(4)
        ->and($evaluation->status)->toBe(EvaluationStatus::New);
});

it('drops the sender name when the submission is anonymous', function () {
    $this->post(route('public.evaluation.store'), [
        'category' => 'general',
        'message' => 'Masukan anonim untuk pengurus.',
        'is_anonymous' => '1',
        'sender_name' => 'Nama Rahasia',
    ])->assertSessionHasNoErrors();

    $evaluation = Evaluation::query()->sole();

    expect($evaluation->is_anonymous)->toBeTrue()
        ->and($evaluation->sender_name)->toBeNull()
        ->and($evaluation->senderLabel())->toBe('Anonim');
});

it('rejects invalid evaluations', function (array $payload) {
    $this->post(route('public.evaluation.store'), $payload)->assertSessionHasErrors();
    expect(Evaluation::query()->count())->toBe(0);
})->with([
    'missing category' => [['message' => 'Masukan yang cukup panjang.']],
    'unknown category' => [['category' => 'nope', 'message' => 'Masukan yang cukup panjang.']],
    'too short message' => [['category' => 'general', 'message' => 'pendek']],
    'rating out of range' => [['category' => 'general', 'rating' => 9, 'message' => 'Masukan yang cukup panjang.']],
]);

it('blocks bots that fill the honeypot field', function () {
    $this->post(route('public.evaluation.store'), [
        'category' => 'general',
        'message' => 'Masukan yang cukup panjang.',
        'website' => 'http://spam.example',
    ])->assertSessionHasErrors('website');

    expect(Evaluation::query()->count())->toBe(0);
});
