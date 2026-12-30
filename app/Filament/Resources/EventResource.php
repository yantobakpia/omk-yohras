<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Konten Website';

    protected static ?string $navigationLabel = 'Agenda';

    protected static ?string $modelLabel = 'Agenda';

    protected static ?string $pluralModelLabel = 'Agenda';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Kegiatan')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Nama kegiatan')
                    ->required()
                    ->maxLength(200)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, ?string $state, Set $set) {
                        if ($operation === 'create') {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),
                Forms\Components\TextInput::make('slug')
                    ->label('Slug URL')
                    ->required()
                    ->maxLength(200)
                    ->unique(ignoreRecord: true),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi kegiatan')
                    ->rows(6)
                    ->required()
                    ->columnSpanFull(),
            ])->columns(2),
            Forms\Components\Section::make('Waktu dan Lokasi')->schema([
                Forms\Components\DateTimePicker::make('start_at')
                    ->label('Mulai')
                    ->required()
                    ->seconds(false)
                    ->native(false),
                Forms\Components\DateTimePicker::make('end_at')
                    ->label('Selesai')
                    ->required()
                    ->seconds(false)
                    ->native(false)
                    ->afterOrEqual('start_at')
                    ->validationMessages(['after_or_equal' => 'Waktu selesai tidak boleh lebih awal dari waktu mulai.']),
                Forms\Components\TextInput::make('location')
                    ->label('Lokasi')
                    ->required()
                    ->maxLength(200),
            ])->columns(3),
            Forms\Components\Section::make('Poster dan Status')->schema([
                Forms\Components\FileUpload::make('poster')
                    ->label('Poster kegiatan')
                    ->image()
                    ->disk('public')
                    ->directory('agenda')
                    ->maxSize(4096)
                    ->imageEditor()
                    ->helperText('Maksimal 4 MB.'),
                Forms\Components\Toggle::make('is_cancelled')
                    ->label('Kegiatan dibatalkan')
                    ->helperText('Agenda yang dibatalkan tetap tampil di situs dengan penanda batal dan tidak dihitung sebagai agenda mendatang.'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Nama kegiatan')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(60),
                Tables\Columns\TextColumn::make('start_at')
                    ->label('Mulai')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_at')
                    ->label('Selesai')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi')
                    ->limit(40)
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (Event $record): string => $record->statusValue(now())['label'])
                    ->color(fn (Event $record): string => $record->statusValue(now())['color']),
                Tables\Columns\TextColumn::make('evaluations_count')
                    ->label('Masukan')
                    ->counts('evaluations')
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('mendatang')
                    ->label('Agenda mendatang')
                    ->query(fn (Builder $query): Builder => $query->where('is_cancelled', false)->where('end_at', '>=', now())),
                Tables\Filters\Filter::make('selesai')
                    ->label('Sudah selesai')
                    ->query(fn (Builder $query): Builder => $query->where('end_at', '<', now())),
                Tables\Filters\TernaryFilter::make('is_cancelled')->label('Dibatalkan'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('cancel')
                        ->label('Tandai dibatalkan')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Batalkan kegiatan')
                        ->modalDescription('Kegiatan akan ditandai batal dan tetap terlihat di situs dengan status "Dibatalkan".')
                        ->visible(fn (Event $record): bool => ! $record->is_cancelled && $record->end_at->isFuture())
                        ->action(function (Event $record): void {
                            $record->update(['is_cancelled' => true]);

                            Notification::make()
                                ->title('Kegiatan ditandai dibatalkan')
                                ->success()
                                ->send();
                        }),
                    Tables\Actions\Action::make('preview')
                        ->label('Pratinjau di situs')
                        ->icon('heroicon-o-arrow-top-right-on-square')
                        ->url(fn (Event $record): string => route('agenda.show', $record->slug))
                        ->openUrlInNewTab(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('start_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'view' => Pages\ViewEvent::route('/{record}'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
