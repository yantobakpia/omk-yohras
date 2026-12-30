<?php

namespace App\Support;

use App\Enums\EvaluationCategory;
use App\Enums\EvaluationStatus;
use App\Models\Evaluation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Menyiapkan baris data masukan/evaluasi untuk diekspor ke PDF atau CSV.
 */
class EvaluationExport
{
    public const COLUMNS = [
        'Diterima',
        'Pengirim',
        'Kategori',
        'Kegiatan',
        'Nilai',
        'Status',
        'Isi Masukan',
        'Catatan Pengurus',
    ];

    /**
     * @return Collection<int, array<int, string>>
     */
    public static function rows(Builder $query): Collection
    {
        return $query
            ->with('event')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Evaluation $item): array => [
                $item->created_at?->translatedFormat('d/m/Y H:i') ?? '-',
                $item->senderLabel(),
                $item->category?->label() ?? '-',
                $item->event?->title ?? 'Tidak terkait',
                $item->rating ? (string) $item->rating : '-',
                $item->status?->label() ?? '-',
                Str::limit(strip_tags((string) $item->message), 400),
                Str::limit(strip_tags((string) $item->admin_notes), 200) ?: '-',
            ]);
    }

    /**
     * @return array{total: int, average: ?float, per_category: array<string, int>, per_status: array<string, int>}
     */
    public static function summary(Builder $query): array
    {
        return [
            'total' => $query->clone()->count(),
            'average' => round((float) $query->clone()->avg('rating'), 1) ?: null,
            'per_category' => $query->clone()
                ->reorder()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category')
                ->mapWithKeys(fn ($total, $category): array => [
                    EvaluationCategory::tryFrom((string) $category)?->label() ?? 'Lainnya' => (int) $total,
                ])
                ->all(),
            'per_status' => $query->clone()
                ->reorder()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->mapWithKeys(fn ($total, $status): array => [
                    EvaluationStatus::tryFrom((string) $status)?->label() ?? 'Lainnya' => (int) $total,
                ])
                ->all(),
        ];
    }

    public static function filename(string $extension): string
    {
        return 'masukan-evaluasi-'.now()->format('Ymd-His').'.'.$extension;
    }
}
