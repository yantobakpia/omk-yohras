<?php

namespace App\Filament\Resources;

use App\Enums\NewsStatus;
use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Konten Website';

    protected static ?string $navigationLabel = 'Berita';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Isi Berita')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul berita')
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
                    ->unique(ignoreRecord: true)
                    ->helperText('Terbentuk otomatis dari judul. Ubah hanya bila perlu.'),
                Forms\Components\RichEditor::make('content')
                    ->label('Isi berita')
                    ->required()
                    ->columnSpanFull(),
            ])->columns(2),
            Forms\Components\Section::make('Publikasi')->schema([
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options(NewsStatus::options())
                    ->default(NewsStatus::Draft->value)
                    ->required()
                    ->live()
                    ->helperText('Berita berstatus "Terbit" baru tampil di situs setelah jadwal terbit terlewati.'),
                Forms\Components\DateTimePicker::make('published_at')
                    ->label('Jadwal terbit')
                    ->seconds(false)
                    ->native(false)
                    ->default(now())
                    ->required(fn (Forms\Get $get): bool => $get('status') === NewsStatus::Published->value)
                    ->helperText('Kosongkan bila berita masih berupa draf.'),
                Forms\Components\TextInput::make('author_display')
                    ->label('Nama penulis yang tampil')
                    ->maxLength(100)
                    ->default(fn (): ?string => Auth::user()?->name)
                    ->helperText('Boleh dikosongkan; sistem memakai nama akun pengurus.'),
            ])->columns(3),
            Forms\Components\Section::make('Gambar Utama')->schema([
                Forms\Components\FileUpload::make('cover_image')
                    ->label('Foto utama')
                    ->image()
                    ->disk('public')
                    ->directory('berita')
                    ->maxSize(4096)
                    ->imageEditor()
                    ->helperText('Rasio mendatar (16:9) paling sesuai. Maksimal 4 MB.'),
                Forms\Components\TextInput::make('cover_caption')
                    ->label('Keterangan foto')
                    ->maxLength(200),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('Foto')
                    ->disk('public')
                    ->height(40)
                    ->width(64),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(70),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (NewsStatus $state): string => $state->label())
                    ->color(fn (NewsStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Jadwal terbit')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-')
                    ->sortable(),
                Tables\Columns\TextColumn::make('author_display')
                    ->label('Penulis')
                    ->placeholder('-')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(NewsStatus::options()),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('preview')
                        ->label('Pratinjau di situs')
                        ->icon('heroicon-o-arrow-top-right-on-square')
                        ->url(fn (News $record): string => route('berita.show', $record->slug))
                        ->openUrlInNewTab()
                        ->visible(fn (News $record): bool => $record->isPubliclyVisible()),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('author');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'view' => Pages\ViewNews::route('/{record}'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
