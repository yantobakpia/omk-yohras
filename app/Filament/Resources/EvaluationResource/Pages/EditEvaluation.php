<?php

namespace App\Filament\Resources\EvaluationResource\Pages;

use App\Enums\EvaluationStatus;
use App\Filament\Resources\EvaluationResource;
use Filament\Resources\Pages\EditRecord;

class EditEvaluation extends EditRecord
{
    protected static string $resource = EvaluationResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (($data['status'] ?? null) !== EvaluationStatus::New->value) {
            $data['reviewed_at'] = $this->record->reviewed_at ?? now();
        }

        return $data;
    }
}
