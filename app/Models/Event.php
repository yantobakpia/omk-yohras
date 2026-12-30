<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'start_at',
        'end_at',
        'poster',
        'is_cancelled',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'is_cancelled' => 'boolean',
        ];
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function status(CarbonInterface $now): string
    {
        return $this->statusValue($now)['key'];
    }

    /**
     * @return array{key: string, label: string, color: string}
     */
    public function statusValue(CarbonInterface $now): array
    {
        if ($this->is_cancelled) {
            return ['key' => 'cancelled', 'label' => 'Dibatalkan', 'color' => 'danger'];
        }

        if ($now->lt($this->start_at)) {
            return ['key' => 'upcoming', 'label' => 'Akan datang', 'color' => 'info'];
        }

        if ($now->lte($this->end_at)) {
            return ['key' => 'ongoing', 'label' => 'Sedang berlangsung', 'color' => 'warning'];
        }

        return ['key' => 'finished', 'label' => 'Selesai', 'color' => 'success'];
    }

    public function scopeUpcoming(Builder $query, CarbonInterface $now): Builder
    {
        return $query->where('is_cancelled', false)->where('end_at', '>=', $now);
    }
}
