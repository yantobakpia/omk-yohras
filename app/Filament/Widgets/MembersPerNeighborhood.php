<?php

namespace App\Filament\Widgets;

use App\Models\Neighborhood;
use Filament\Widgets\ChartWidget;

class MembersPerNeighborhood extends ChartWidget
{
    protected static ?string $heading = 'Anggota per lingkungan';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $rows = Neighborhood::query()
            ->withCount('members')
            ->orderBy('name')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah anggota',
                    'data' => $rows->pluck('members_count')->all(),
                    'backgroundColor' => '#344D3B',
                ],
            ],
            'labels' => $rows->pluck('name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
