<?php

namespace App\Http\Requests;

use App\Enums\EvaluationCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_anonymous' => $this->boolean('is_anonymous'),
            'sender_name' => $this->boolean('is_anonymous') ? null : $this->input('sender_name'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'sender_name' => ['nullable', 'string', 'max:100'],
            'is_anonymous' => ['boolean'],
            'event_id' => ['nullable', 'integer', Rule::exists('events', 'id')],
            'category' => ['required', Rule::enum(EvaluationCategory::class)],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'website' => ['nullable', 'string', 'max:0'], // honeypot
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'sender_name' => 'nama pengirim',
            'event_id' => 'kegiatan',
            'category' => 'kategori',
            'rating' => 'penilaian',
            'message' => 'isi masukan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website.max' => 'Pengiriman terdeteksi sebagai spam.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function evaluationData(): array
    {
        $data = $this->validated();
        $anonymous = (bool) $data['is_anonymous'];

        return [
            'sender_name' => $anonymous ? null : ($data['sender_name'] ?? null),
            'is_anonymous' => $anonymous,
            'event_id' => $data['event_id'] ?? null,
            'category' => $data['category'],
            'rating' => $data['rating'] ?? null,
            'message' => $data['message'],
        ];
    }
}
