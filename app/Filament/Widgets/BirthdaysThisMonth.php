<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class BirthdaysThisMonth extends TableWidget
{
    protected static ?string $heading = 'Ulang tahun bulan ini';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Member::query()
                    ->with('neighborhood')
                    ->birthdayInMonth(now()->month)
                    ->orderByRaw('DAY(birth_date)')
            )
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->label('Nama')->limit(28)->wrap(),
                Tables\Columns\TextColumn::make('birth_date')->label('Tanggal')->date('d/m'),
                Tables\Columns\TextColumn::make('neighborhood.name')->label('Lingkungan')->limit(20),
            ])
            ->paginated(false)
            ->emptyStateHeading('Tidak ada ulang tahun bulan ini');
    }
}
