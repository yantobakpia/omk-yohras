<?php

namespace App\Filament\Widgets;

use App\Models\Evaluation;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class EvaluationsPerMonth extends ChartWidget
{
    protected static ?string $heading = 'Masukan enam bulan terakhir';

    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $start = now()->startOfMonth()->subMonths(5);
        $raw = Evaluation::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('substr(created_at, 1, 7) as periode, COUNT(*) as jumlah')
            ->groupBy('periode')
            ->pluck('jumlah', 'periode');

        $labels = [];
        $values = [];

        for ($i = 0; $i < 6; $i++) {
            $month = $start->copy()->addMonths($i);
            $labels[] = Carbon::parse($month)->translatedFormat('M Y');
            $values[] = (int) ($raw[$month->format('Y-m')] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah masukan',
                    'data' => $values,
                    'borderColor' => '#B4975A',
                    'backgroundColor' => 'rgba(180, 151, 90, 0.25)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
