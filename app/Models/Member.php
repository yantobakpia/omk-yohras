<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\MemberStatus;
use App\Support\Whatsapp;
use Carbon\Carbon;
use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'neighborhood_id',
        'full_name',
        'gender',
        'birth_date',
        'whatsapp_number',
        'address',
        'parent_name',
        'parent_whatsapp_number',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'status' => MemberStatus::class,
            'birth_date' => 'date',
        ];
    }

    public function neighborhood(): BelongsTo
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function getAgeAttribute(): int
    {
        return Carbon::parse($this->birth_date)->age;
    }

    public function whatsappLink(): ?string
    {
        return Whatsapp::link($this->whatsapp_number);
    }

    public function parentWhatsappLink(): ?string
    {
        return Whatsapp::link($this->parent_whatsapp_number);
    }

    public function scopeBirthdayInMonth(Builder $query, int $month): Builder
    {
        return $query->whereMonth('birth_date', $month);
    }

    public function scopeAgeBetween(Builder $query, ?int $min, ?int $max): Builder
    {
        $today = Carbon::today();

        if ($min !== null) {
            $query->whereDate('birth_date', '<=', $today->copy()->subYears($min)->toDateString());
        }

        if ($max !== null) {
            $query->whereDate('birth_date', '>', $today->copy()->subYears($max + 1)->toDateString());
        }

        return $query;
    }
}
