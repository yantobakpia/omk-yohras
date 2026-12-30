<?php

namespace App\Filament\Resources\EvaluationResource\Pages;

use App\Filament\Resources\EvaluationResource;
use App\Models\Evaluation;
use Filament\Actions;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewEvaluation extends ViewRecord
{
    protected static string $resource = EvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('Tindak lanjut'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Masukan')->columns(2)->schema([
                Infolists\Components\TextEntry::make('senderLabel')
                    ->label('Pengirim')
                    ->state(fn (Evaluation $record): string => $record->senderLabel()),
                Infolists\Components\TextEntry::make('event.title')->label('Kegiatan terkait')->placeholder('Tidak terkait kegiatan'),
                Infolists\Components\TextEntry::make('category')->label('Kategori'),
                Infolists\Components\TextEntry::make('rating')->label('Penilaian')->placeholder('Tidak mengisi')->suffix(' / 5'),
                Infolists\Components\TextEntry::make('status')->label('Status')->badge(),
                Infolists\Components\TextEntry::make('created_at')->label('Diterima')->dateTime('d/m/Y H:i'),
                Infolists\Components\TextEntry::make('message')->label('Isi masukan')->columnSpanFull(),
                Infolists\Components\TextEntry::make('admin_notes')->label('Catatan pengurus')->placeholder('-')->columnSpanFull(),
            ]),
        ]);
    }
}
