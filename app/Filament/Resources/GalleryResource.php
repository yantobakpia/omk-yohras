<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Konten Website';

    protected static ?string $navigationLabel = 'Dokumentasi';

    protected static ?string $modelLabel = 'Dokumentasi';

    protected static ?string $pluralModelLabel = 'Dokumentasi';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Album Dokumentasi')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul album')
                    ->required()
                    ->maxLength(200),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->columnSpanFull(),
                Forms\Components\DatePicker::make('event_date')
                    ->label('Tanggal kegiatan')
                    ->native(false)
                    ->maxDate(now()),
            ])->columns(2),
            Forms\Components\Section::make('Foto dan Tautan')->schema([
                Forms\Components\FileUpload::make('cover_image')
                    ->label('Foto sampul')
                    ->image()
                    ->disk('public')
                    ->directory('dokumentasi')
                    ->maxSize(4096)
                    ->imageEditor()
                    ->helperText('Maksimal 4 MB.'),
                Forms\Components\TextInput::make('google_drive_url')
                    ->label('Tautan album Google Drive')
                    ->url()
                    ->maxLength(500)
                    ->rule('regex:/^https:\/\/(drive|photos)\.google\.com\//')
                    ->validationMessages(['regex' => 'Tautan harus diawali https://drive.google.com/ atau https://photos.google.com/.'])
                    ->helperText('Gunakan tautan folder atau album resmi. Tautan non-HTTPS tidak diterima.'),
            ])->columns(2),
            Forms\Components\Section::make('Visibilitas')->schema([
                Forms\Components\Toggle::make('is_published')
                    ->label('Tampilkan di situs')
                    ->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('Sampul')
                    ->disk('public')
                    ->height(40)
                    ->width(64),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul album')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(60),
                Tables\Columns\TextColumn::make('event_date')
                    ->label('Tanggal kegiatan')
                    ->date('d/m/Y')
                    ->placeholder('-')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('Tampil')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')->label('Visibilitas'),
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
            ->defaultSort('event_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
