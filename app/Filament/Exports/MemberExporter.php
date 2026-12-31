<?php

namespace App\Filament\Exports;

use App\Models\Member;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class MemberExporter extends Exporter
{
    protected static ?string $model = Member::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('full_name')->label('Nama lengkap'),
            ExportColumn::make('neighborhood.name')->label('Asal lingkungan'),
            ExportColumn::make('gender')
                ->label('Jenis kelamin')
                ->formatStateUsing(fn ($state) => $state instanceof \BackedEnum ? $state->label() : $state),
            ExportColumn::make('birth_date')->label('Tanggal lahir'),
            ExportColumn::make('age')->label('Usia'),
            ExportColumn::make('whatsapp_number')->label('WhatsApp anggota'),
            ExportColumn::make('parent_name')->label('Nama orang tua / wali'),
            ExportColumn::make('parent_whatsapp_number')->label('WhatsApp orang tua / wali'),
            ExportColumn::make('address')->label('Alamat'),
            ExportColumn::make('status')
                ->label('Status keanggotaan')
                ->formatStateUsing(fn ($state) => $state instanceof \BackedEnum ? $state->label() : $state),
            ExportColumn::make('notes')->label('Catatan internal'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Ekspor data anggota selesai. '.number_format($export->successful_rows).' baris berhasil diekspor.';
    }
}
