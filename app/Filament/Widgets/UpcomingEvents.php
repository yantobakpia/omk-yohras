<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UpcomingEvents extends TableWidget
{
    protected static ?string $heading = 'Agenda mendatang';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Event::query()
                    ->where('is_cancelled', false)
                    ->where('start_at', '>=', now())
                    ->orderBy('start_at')
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Kegiatan')->limit(50)->wrap(),
                Tables\Columns\TextColumn::make('start_at')->label('Mulai')->dateTime('d/m/Y H:i'),
                Tables\Columns\TextColumn::make('location')->label('Lokasi')->limit(30),
            ])
            ->paginated(false)
            ->emptyStateHeading('Belum ada agenda mendatang')
            ->emptyStateDescription('Tambahkan agenda baru agar tampil di beranda situs.');
    }
}
