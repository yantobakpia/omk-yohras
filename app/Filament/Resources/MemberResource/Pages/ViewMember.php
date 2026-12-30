<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewMember extends ViewRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('Ubah'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Identitas Anggota')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('full_name')->label('Nama lengkap'),
                    Infolists\Components\TextEntry::make('gender')->label('Jenis kelamin')->badge(),
                    Infolists\Components\TextEntry::make('birth_date')->label('Tanggal lahir')->date('d/m/Y'),
                    Infolists\Components\TextEntry::make('age')->label('Usia')->suffix(' tahun'),
                ]),
            Infolists\Components\Section::make('Informasi Keanggotaan')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('neighborhood.name')->label('Asal lingkungan'),
                    Infolists\Components\TextEntry::make('status')->label('Status')->badge(),
                ]),
            Infolists\Components\Section::make('Kontak Anggota')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('whatsapp_number')->label('WhatsApp anggota')->placeholder('-'),
                    Infolists\Components\TextEntry::make('address')->label('Alamat')->placeholder('-'),
                ]),
            Infolists\Components\Section::make('Informasi Orang Tua atau Wali')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('parent_name')->label('Nama')->placeholder('-'),
                    Infolists\Components\TextEntry::make('parent_whatsapp_number')->label('WhatsApp')->placeholder('-'),
                ]),
            Infolists\Components\Section::make('Catatan Internal')
                ->schema([
                    Infolists\Components\TextEntry::make('notes')->label('Catatan pengurus')->placeholder('-'),
                ]),
        ]);
    }
}
