<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Support\Barcode;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    public function mount(): void
    {
        parent::mount();

        $barcode = Barcode::normalize(request()->query('barcode'));
        if ($barcode !== null) {
            $this->form->fill([
                'barcode' => $barcode,
            ]);
        }
    }
}
