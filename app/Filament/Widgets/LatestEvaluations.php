<?php

namespace App\Filament\Widgets;

use App\Enums\EvaluationCategory;
use App\Enums\EvaluationStatus;
use App\Models\Evaluation;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestEvaluations extends TableWidget
{
    protected static ?string $heading = 'Masukan terbaru';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Evaluation::query()->with('event')->latest()->limit(5))
            ->columns([
                Tables\Columns\TextColumn::make('senderLabel')
                    ->label('Pengirim')
                    ->state(fn (Evaluation $record): string => $record->senderLabel()),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->formatStateUsing(fn (EvaluationCategory $state): string => $state->label()),
                Tables\Columns\TextColumn::make('message')->label('Isi masukan')->limit(70)->wrap(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (EvaluationStatus $state): string => $state->label())
                    ->color(fn (EvaluationStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('created_at')->label('Diterima')->dateTime('d/m/Y H:i'),
            ])
            ->paginated(false)
            ->emptyStateHeading('Belum ada masukan')
            ->emptyStateDescription('Masukan dari formulir evaluasi publik akan tampil di sini.');
    }
}
