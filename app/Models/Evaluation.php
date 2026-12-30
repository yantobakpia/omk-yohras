<?php

namespace App\Models;

use App\Enums\EvaluationCategory;
use App\Enums\EvaluationStatus;
use Database\Factories\EvaluationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    /** @use HasFactory<EvaluationFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'sender_name',
        'is_anonymous',
        'category',
        'rating',
        'message',
        'status',
        'admin_notes',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'category' => EvaluationCategory::class,
            'status' => EvaluationStatus::class,
            'is_anonymous' => 'boolean',
            'rating' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function senderLabel(): string
    {
        if ($this->is_anonymous || blank($this->sender_name)) {
            return 'Anonim';
        }

        return $this->sender_name;
    }

    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', EvaluationStatus::New);
    }
}
