<?php

namespace App\Filament\Resources\NeighborhoodResource\RelationManagers;

use App\Filament\Resources\MemberResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MembersRelationManager extends RelationManager
{
    protected static string $relationship = 'members';

    protected static ?string $title = 'Anggota lingkungan ini';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('full_name')
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->label('Nama lengkap')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('gender')->label('Jenis kelamin')->badge(),
                Tables\Columns\TextColumn::make('age')->label('Usia'),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('create_member')
                    ->label('Tambah anggota')
                    ->icon('heroicon-o-user-plus')
                    ->url(fn (): string => MemberResource::getUrl('create', ['neighborhood' => $this->getOwnerRecord()->getKey()])),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Ubah')
                    ->url(fn ($record): string => MemberResource::getUrl('edit', ['record' => $record])),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ]);
    }
}
