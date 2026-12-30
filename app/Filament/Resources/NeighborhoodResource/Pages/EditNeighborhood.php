<?php

namespace App\Filament\Resources\NeighborhoodResource\Pages;

use App\Filament\Resources\NeighborhoodResource;
use App\Models\Neighborhood;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditNeighborhood extends EditRecord
{
    protected static string $resource = NeighborhoodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()->label('Lihat detail'),
            Actions\DeleteAction::make()
                ->label('Hapus')
                ->before(function (Actions\DeleteAction $action, Neighborhood $record) {
                    if ($record->hasMembers()) {
                        Notification::make()
                            ->title('Lingkungan masih memiliki anggota')
                            ->body('Pindahkan atau hapus data anggota terlebih dahulu, atau nonaktifkan lingkungan ini.')
                            ->danger()
                            ->send();

                        $action->cancel();
                    }
                }),
        ];
    }
}
