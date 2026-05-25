<?php

namespace App\Filament\Resources\Receptions\Pages;

use App\Filament\Resources\Receptions\ReceptionResource;
use App\Services\ReceptionService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateReception extends CreateRecord
{
    protected static string $resource = ReceptionResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $lines = $data['detail_lines'] ?? [];
        unset($data['detail_lines']);

        return app(ReceptionService::class)->create($data, $lines);
    }
}
