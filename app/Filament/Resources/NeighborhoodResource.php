<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NeighborhoodResource\Pages;
use App\Filament\Resources\NeighborhoodResource\RelationManagers\MembersRelationManager;
use App\Models\Neighborhood;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NeighborhoodResource extends Resource
{
    protected static ?string $model = Neighborhood::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationGroup = 'Keanggotaan';

    protected static ?string $navigationLabel = 'Data Lingkungan';

    protected static ?string $modelLabel = 'Lingkungan';

    protected static ?string $pluralModelLabel = 'Lingkungan';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama lingkungan')
                ->required()
                ->maxLength(100)
                ->unique(ignoreRecord: true),
            Forms\Components\Textarea::make('description')
                ->label('Deskripsi')
                ->rows(3)
                ->maxLength(1000),
            Forms\Components\Toggle::make('is_active')
                ->label('Lingkungan aktif')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama lingkungan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('members_count')
                    ->label('Jumlah anggota')
                    ->counts('members')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Status aktif'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Hapus lingkungan')
                    ->modalDescription(fn (Neighborhood $record): string => $record->hasMembers()
                        ? 'Lingkungan ini masih memiliki '.$record->members()->withTrashed()->count().' anggota (termasuk yang terhapus sementara). Hapus tidak akan dijalankan.'
                        : 'Lingkungan akan dihapus permanen.')
                    ->before(function (Tables\Actions\DeleteAction $action, Neighborhood $record) {
                        if ($record->hasMembers()) {
                            Notification::make()
                                ->title('Lingkungan masih memiliki anggota')
                                ->body('Pindahkan atau hapus permanen data anggota (termasuk yang terhapus sementara) terlebih dahulu, atau nonaktifkan lingkungan ini.')
                                ->danger()
                                ->send();

                            $action->cancel();
                        }
                    }),
            ])
            ->defaultSort('name');
    }

    public static function getRelations(): array
    {
        return [
            MembersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNeighborhoods::route('/'),
            'create' => Pages\CreateNeighborhood::route('/create'),
            'view' => Pages\ViewNeighborhood::route('/{record}'),
            'edit' => Pages\EditNeighborhood::route('/{record}/edit'),
        ];
    }
}
