<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNews extends EditRecord
{
    protected static string $resource = NewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()->label('Lihat detail'),
            Actions\Action::make('preview')
                ->label('Pratinjau di situs')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn (): string => route('berita.show', $this->record->slug))
                ->openUrlInNewTab()
                ->visible(fn (): bool => $this->record->isPubliclyVisible()),
            Actions\DeleteAction::make()->label('Hapus'),
        ];
    }
}
