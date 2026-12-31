<?php

namespace App\Filament\Resources;

use App\Enums\Gender;
use App\Enums\MemberStatus;
use App\Filament\Resources\MemberResource\Pages;
use App\Models\Member;
use App\Support\Whatsapp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Keanggotaan';

    protected static ?string $navigationLabel = 'Data Anggota';

    protected static ?string $modelLabel = 'Anggota';

    protected static ?string $pluralModelLabel = 'Anggota';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'full_name';

    protected static bool $isGloballySearchable = false;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identitas Anggota')
                ->columns(['default' => 1, 'md' => 2])
                ->schema([
                    Forms\Components\TextInput::make('full_name')
                        ->label('Nama lengkap')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('gender')
                        ->label('Jenis kelamin')
                        ->options(Gender::options())
                        ->required(),
                    Forms\Components\DatePicker::make('birth_date')
                        ->label('Tanggal lahir')
                        ->required()
                        ->maxDate(now())
                        ->native(false)
                        ->displayFormat('d/m/Y'),
                    Forms\Components\Placeholder::make('age')
                        ->label('Usia')
                        ->content(fn (?Member $record): string => $record?->birth_date
                            ? $record->age.' tahun'
                            : 'Usia dihitung otomatis saat tanggal lahir diisi.'),
                ]),
            Forms\Components\Section::make('Informasi Keanggotaan')
                ->columns(['default' => 1, 'md' => 2])
                ->schema([
                    Forms\Components\Select::make('neighborhood_id')
                        ->label('Asal lingkungan')
                        ->relationship(
                            name: 'neighborhood',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query) => $query->orderBy('name'),
                        )
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\Select::make('status')
                        ->label('Status keanggotaan')
                        ->options(MemberStatus::options())
                        ->default(MemberStatus::Active->value)
                        ->required(),
                ]),
            Forms\Components\Section::make('Kontak Anggota')
                ->columns(['default' => 1, 'md' => 2])
                ->schema([
                    Forms\Components\TextInput::make('whatsapp_number')
                        ->label('Nomor WhatsApp anggota')
                        ->tel()
                        ->maxLength(20)
                        ->helperText('Contoh: 081234567890. Nomor akan dinormalisasi otomatis.')
                        ->rule(fn (): \Closure => function (string $attribute, $value, \Closure $fail) {
                            if (filled($value) && ! Whatsapp::isValid((string) $value)) {
                                $fail('Nomor WhatsApp tidak valid.');
                            }
                        }),
                    Forms\Components\TextInput::make('address')
                        ->label('Alamat')
                        ->maxLength(255)
                        ->columnSpanFull(),
                ]),
            Forms\Components\Section::make('Informasi Orang Tua atau Wali')
                ->description('Dapat dikosongkan apabila tidak relevan atau belum tersedia.')
                ->columns(['default' => 1, 'md' => 2])
                ->schema([
                    Forms\Components\TextInput::make('parent_name')
                        ->label('Nama orang tua atau wali')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('parent_whatsapp_number')
                        ->label('Nomor WhatsApp orang tua atau wali')
                        ->tel()
                        ->maxLength(20)
                        ->rule(fn (): \Closure => function (string $attribute, $value, \Closure $fail) {
                            if (filled($value) && ! Whatsapp::isValid((string) $value)) {
                                $fail('Nomor WhatsApp orang tua atau wali tidak valid.');
                            }
                        }),
                ]),
            Forms\Components\Section::make('Catatan Internal')
                ->schema([
                    Forms\Components\Textarea::make('notes')
                        ->label('Catatan pengurus')
                        ->rows(3)
                        ->maxLength(2000),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama lengkap')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('neighborhood.name')
                    ->label('Lingkungan')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('gender')
                    ->label('Jenis kelamin')
                    ->badge(),
                Tables\Columns\TextColumn::make('age')
                    ->label('Usia')
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy('birth_date', $direction === 'asc' ? 'desc' : 'asc')),
                Tables\Columns\TextColumn::make('whatsapp_number')
                    ->label('WhatsApp anggota')
                    ->searchable()
                    ->toggleable()
                    ->url(fn (Member $record): ?string => $record->whatsappLink())
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('parent_name')
                    ->label('Orang tua / wali')
                    ->toggleable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent_whatsapp_number')
                    ->label('WhatsApp orang tua')
                    ->toggleable()
                    ->url(fn (Member $record): ?string => $record->parentWhatsappLink())
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
                Tables\Columns\TextColumn::make('birth_date')
                    ->label('Tanggal lahir')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('address')
                    ->label('Alamat')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limit(40),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('neighborhood_id')
                    ->label('Lingkungan')
                    ->relationship('neighborhood', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('gender')
                    ->label('Jenis kelamin')
                    ->options(Gender::options()),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status keanggotaan')
                    ->options(MemberStatus::options()),
                Tables\Filters\Filter::make('age')
                    ->label('Rentang usia')
                    ->form([
                        Forms\Components\TextInput::make('age_from')->label('Usia minimum')->numeric(),
                        Forms\Components\TextInput::make('age_to')->label('Usia maksimum')->numeric(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->ageBetween(
                            filled($data['age_from'] ?? null) ? (int) $data['age_from'] : null,
                            filled($data['age_to'] ?? null) ? (int) $data['age_to'] : null,
                        );
                    }),
                Tables\Filters\TrashedFilter::make()->label('Data terhapus'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('whatsapp')
                        ->label('Hubungi anggota')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('success')
                        ->url(fn (Member $record): ?string => $record->whatsappLink())
                        ->openUrlInNewTab()
                        ->visible(fn (Member $record): bool => filled($record->whatsappLink())),
                    Tables\Actions\Action::make('whatsapp_parent')
                        ->label('Hubungi orang tua / wali')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('info')
                        ->url(fn (Member $record): ?string => $record->parentWhatsappLink())
                        ->openUrlInNewTab()
                        ->visible(fn (Member $record): bool => filled($record->parentWhatsappLink())),
                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus')
                        ->modalHeading('Hapus data anggota')
                        ->modalDescription('Data anggota akan dihapus sementara (soft delete) dan dapat dipulihkan.'),
                    Tables\Actions\RestoreAction::make()->label('Pulihkan'),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn (): bool => Auth::user()?->can('delete', Member::class) ?? false),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('full_name');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScope(SoftDeletingScope::class)
            ->with('neighborhood');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMembers::route('/'),
            'create' => Pages\CreateMember::route('/create'),
            'view' => Pages\ViewMember::route('/{record}'),
            'edit' => Pages\EditMember::route('/{record}/edit'),
        ];
    }
}
