<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewNews extends ViewRecord
{
    protected static string $resource = NewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('Ubah'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Berita')->schema([
                Infolists\Components\TextEntry::make('title')->label('Judul'),
                Infolists\Components\TextEntry::make('slug')->label('Slug URL'),
                Infolists\Components\TextEntry::make('status')->label('Status')->badge(),
                Infolists\Components\TextEntry::make('published_at')->label('Jadwal terbit')->dateTime('d/m/Y H:i')->placeholder('-'),
                Infolists\Components\TextEntry::make('author_display')->label('Penulis')->placeholder('-'),
                Infolists\Components\TextEntry::make('content')->label('Isi berita')->html()->columnSpanFull(),
            ])->columns(2),
        ]);
    }
}
