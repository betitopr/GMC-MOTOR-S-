<?php

namespace App\Filament\Resources\Receptions\Schemas;

use App\Models\Product;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReceptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Recepción')
                    ->schema([
                        Select::make('supplier_id')
                            ->label('Proveedor')
                            ->relationship('supplier', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        DateTimePicker::make('date')
                            ->label('Fecha')
                            ->timezone('America/Lima')
                            ->displayFormat('d/m/Y h:i A')
                            ->format('Y-m-d H:i:s')
                            ->native(false)
                            ->locale('es')
                            ->firstDayOfWeek(1)
                            ->closeOnDateSelection(false)
                            ->seconds(false)
                            ->placeholder('dd/mm/aaaa hh:mm AM/PM')
                            ->default(now())
                            ->required(),
                        Textarea::make('notes')
                            ->label('Notas')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Detalle de ingreso')
                    ->schema([
                        Repeater::make('detail_lines')
                            ->label('Productos')
                            ->schema([
                                Select::make('product_id')
                                    ->label('Producto')
                                    ->searchable()
                                    ->preload()
                                    ->getSearchResultsUsing(function (string $search): array {
                                        return Product::query()
                                            ->where(function ($q) use ($search): void {
                                                $q->where('name', 'like', '%'.$search.'%')
                                                    ->orWhere('barcode', $search);
                                            })
                                            ->orderBy('name')
                                            ->limit(50)
                                            ->get()
                                            ->mapWithKeys(fn (Product $p): array => [$p->id => $p->name.' ('.($p->barcode ?? '—').')'])
                                            ->all();
                                    })
                                    ->getOptionLabelUsing(fn ($value): ?string => Product::query()->find($value)?->name)
                                    ->required(),
                                TextInput::make('quantity')
                                    ->label('Cantidad')
                                    ->integer()
                                    ->required()
                                    ->minValue(1),
                                TextInput::make('purchase_price')
                                    ->label('Precio compra')
                                    ->numeric()
                                    ->prefix('S/')
                                    ->required()
                                    ->minValue(0),
                            ])
                            ->columns(3)
                            ->defaultItems(1)
                            ->minItems(1)
                            ->required()
                            ->collapsible(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
