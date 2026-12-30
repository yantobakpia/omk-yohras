<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use App\Support\Whatsapp;
use Filament\Resources\Pages\CreateRecord;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['whatsapp_number'] = Whatsapp::normalize($data['whatsapp_number'] ?? null);
        $data['parent_whatsapp_number'] = Whatsapp::normalize($data['parent_whatsapp_number'] ?? null);

        if (blank($data['neighborhood_id'] ?? null) && filled(request()->query('neighborhood'))) {
            $data['neighborhood_id'] = request()->query('neighborhood');
        }

        return $data;
    }
}
