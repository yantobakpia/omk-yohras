<?php

namespace App\Filament\Resources;

use App\Enums\EvaluationCategory;
use App\Enums\EvaluationStatus;
use App\Filament\Resources\EvaluationResource\Pages;
use App\Models\Evaluation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class EvaluationResource extends Resource
{
    protected static ?string $model = Evaluation::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox';

    protected static ?string $navigationGroup = 'Masukan';

    protected static ?string $navigationLabel = 'Masukan dan Evaluasi';

    protected static ?string $modelLabel = 'Masukan';

    protected static ?string $pluralModelLabel = 'Masukan dan Evaluasi';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'sender_name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['sender_name', 'message'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return ['Kategori' => $record->category?->getLabel() ?? '-'];
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Isi Masukan')
                ->description('Isi masukan dari umat tidak dapat diubah. Perubahan hanya pada status dan catatan pengurus.')
                ->schema([
                    Forms\Components\Placeholder::make('sender')
                        ->label('Pengirim')
                        ->content(fn (?Evaluation $record): string => $record?->senderLabel() ?? '-'),
                    Forms\Components\Placeholder::make('event')
                        ->label('Kegiatan terkait')
                        ->content(fn (?Evaluation $record): string => $record?->event?->title ?? 'Tidak terkait kegiatan'),
                    Forms\Components\Placeholder::make('category')
                        ->label('Kategori')
                        ->content(fn (?Evaluation $record): string => $record?->category?->label() ?? '-'),
                    Forms\Components\Placeholder::make('rating')
                        ->label('Penilaian')
                        ->content(fn (?Evaluation $record): string => $record?->rating ? $record->rating.' dari 5' : 'Tidak mengisi'),
                    Forms\Components\Placeholder::make('message')
                        ->label('Isi masukan')
                        ->content(fn (?Evaluation $record): string => $record?->message ?? '-')
                        ->columnSpanFull(),
                ])->columns(2),
            Forms\Components\Section::make('Tindak Lanjut')->schema([
                Forms\Components\Select::make('status')
                    ->label('Status penanganan')
                    ->options(EvaluationStatus::options())
                    ->required(),
                Forms\Components\Textarea::make('admin_notes')
                    ->label('Catatan pengurus')
                    ->rows(5)
                    ->maxLength(2000)
                    ->helperText('Catatan internal, tidak tampil di situs.'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('senderLabel')
                    ->label('Pengirim')
                    ->state(fn (Evaluation $record): string => $record->senderLabel())
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->where('sender_name', 'like', "%{$search}%"))
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy('sender_name', $direction)),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (EvaluationCategory $state): string => $state->label()),
                Tables\Columns\TextColumn::make('event.title')
                    ->label('Kegiatan')
                    ->placeholder('Tidak terkait')
                    ->limit(30)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('rating')
                    ->label('Nilai')
                    ->placeholder('-')
                    ->sortable(),
                Tables\Columns\TextColumn::make('message')
                    ->label('Isi masukan')
                    ->limit(60)
                    ->wrap(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (EvaluationStatus $state): string => $state->label())
                    ->color(fn (EvaluationStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('reviewed_at')
                    ->label('Ditinjau')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diterima')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Status')->options(EvaluationStatus::options()),
                Tables\Filters\SelectFilter::make('category')->label('Kategori')->options(EvaluationCategory::options()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->label('Tindak lanjut'),
                Tables\Actions\Action::make('mark_in_review')
                    ->label('Tandai ditinjau')
                    ->icon('heroicon-o-eye')
                    ->color('warning')
                    ->visible(fn (Evaluation $record): bool => $record->status === EvaluationStatus::New)
                    ->action(function (Evaluation $record): void {
                        $record->update([
                            'status' => EvaluationStatus::InReview,
                            'reviewed_at' => now(),
                        ]);

                        Notification::make()->title('Masukan ditandai sedang ditinjau')->success()->send();
                    }),
                Tables\Actions\Action::make('mark_done')
                    ->label('Tandai selesai')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Evaluation $record): bool => $record->status !== EvaluationStatus::Done)
                    ->action(function (Evaluation $record): void {
                        $record->update([
                            'status' => EvaluationStatus::Done,
                            'reviewed_at' => now(),
                        ]);

                        Notification::make()->title('Masukan ditandai selesai')->success()->send();
                    }),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('delete', Evaluation::class) ?? false),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Evaluation::query()->new()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('event');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvaluations::route('/'),
            'view' => Pages\ViewEvaluation::route('/{record}'),
            'edit' => Pages\EditEvaluation::route('/{record}/edit'),
        ];
    }
}
