<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Exports\MemberExporter;
use App\Filament\Resources\MemberResource;
use App\Models\Member;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ListMembers extends ListRecords
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ExportAction::make()
                ->label('Ekspor anggota')
                ->exporter(MemberExporter::class)
                ->visible(fn (): bool => Auth::user()?->can('export', Member::class) ?? false),
            Actions\CreateAction::make()->label('Tambah anggota'),
        ];
    }

    public function table(Table $table): Table
    {
        return parent::table($table)
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\RestoreAction::make(),
                ]),
            ]);
    }
}
