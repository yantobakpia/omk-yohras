<?php

namespace App\Filament\Resources;

use App\Enums\AnnouncementPriority;
use App\Filament\Resources\AnnouncementResource\Pages;
use App\Models\Announcement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'Konten Website';

    protected static ?string $navigationLabel = 'Pengumuman';

    protected static ?string $modelLabel = 'Pengumuman';

    protected static ?string $pluralModelLabel = 'Pengumuman';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Isi Pengumuman')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul pengumuman')
                    ->required()
                    ->maxLength(200),
                Forms\Components\Textarea::make('content')
                    ->label('Isi pengumuman')
                    ->required()
                    ->rows(6)
                    ->columnSpanFull(),
            ])->columns(2),
            Forms\Components\Section::make('Poster Kegiatan')->schema([
                Forms\Components\FileUpload::make('poster')
                    ->label('Poster kegiatan')
                    ->helperText('Gambar pendukung pengumuman, misalnya poster kegiatan dalam format JPG atau PNG.')
                    ->image()
                    ->disk('public')
                    ->directory('pengumuman')
                    ->maxSize(4096)
                    ->imageEditor()
                    ->columnSpanFull(),
            ])->collapsible(),
            Forms\Components\Section::make('Penayangan')->schema([
                Forms\Components\Select::make('event_id')
                    ->label('Terkait agenda')
                    ->relationship('event', 'title')
                    ->searchable()
                    ->preload()
                    ->helperText('Pengumuman yang dibuat otomatis dari agenda sudah terhubung. Kosongkan bila tidak terkait agenda.'),
                Forms\Components\Select::make('priority')
                    ->label('Prioritas')
                    ->options(AnnouncementPriority::options())
                    ->default(AnnouncementPriority::Normal->value)
                    ->required(),
                Forms\Components\Toggle::make('is_pinned')
                    ->label('Sematkan di atas')
                    ->helperText('Pengumuman tersemat selalu tampil paling atas di halaman pengumuman.'),
                Forms\Components\Toggle::make('is_published')
                    ->label('Terbitkan')
                    ->default(true),
                Forms\Components\DateTimePicker::make('published_at')
                    ->label('Tanggal terbit')
                    ->seconds(false)
                    ->native(false)
                    ->default(now())
                    ->required(fn (Forms\Get $get): bool => (bool) $get('is_published')),
                Forms\Components\DateTimePicker::make('expires_at')
                    ->label('Berakhir pada')
                    ->seconds(false)
                    ->native(false)
                    ->after('published_at')
                    ->helperText('Kosongkan bila pengumuman berlaku tanpa batas waktu.'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\IconColumn::make('is_pinned')
                    ->label('Semat')
                    ->boolean(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(70),
                Tables\Columns\TextColumn::make('priority')
                    ->label('Prioritas')
                    ->badge()
                    ->formatStateUsing(fn (AnnouncementPriority $state): string => $state->label())
                    ->color(fn (AnnouncementPriority $state): string => $state->color()),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('Terbit')
                    ->boolean(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Terbit pada')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('expires_at')
                    ->label('Berakhir')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Tanpa batas'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')->label('Status terbit'),
                Tables\Filters\SelectFilter::make('priority')->label('Prioritas')->options(AnnouncementPriority::options()),
                Tables\Filters\Filter::make('aktif')
                    ->label('Sedang tayang')
                    ->query(fn ($query) => $query->active()),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('is_pinned', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnnouncements::route('/'),
            'create' => Pages\CreateAnnouncement::route('/create'),
            'edit' => Pages\EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
