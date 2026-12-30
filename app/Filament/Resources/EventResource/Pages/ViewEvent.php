<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Filament\Resources\EventResource;
use Filament\Actions;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewEvent extends ViewRecord
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('Ubah'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Kegiatan')->schema([
                Infolists\Components\TextEntry::make('title')->label('Nama kegiatan'),
                Infolists\Components\TextEntry::make('location')->label('Lokasi'),
                Infolists\Components\TextEntry::make('start_at')->label('Mulai')->dateTime('d/m/Y H:i'),
                Infolists\Components\TextEntry::make('end_at')->label('Selesai')->dateTime('d/m/Y H:i'),
                Infolists\Components\TextEntry::make('description')->label('Deskripsi')->columnSpanFull(),
            ])->columns(2),
        ]);
    }
}
