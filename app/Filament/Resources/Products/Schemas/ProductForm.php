<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Livewire\ProductStockAdjustment;
use App\Models\Product;
use App\Support\Barcode;
use App\Support\DisplayLabels;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Livewire as LivewireField;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos del producto')
                    ->schema([
                        Select::make('category_id')
                            ->label('Categoría')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(200),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('barcode')
                            ->label('Código de barras (CODE128)')
                            ->maxLength(Barcode::MAX_LENGTH)
                            ->unique(ignoreRecord: true)
                            ->rules([
                                'nullable',
                                'string',
                                'max:'.Barcode::MAX_LENGTH,
                                'regex:/^[A-Za-z0-9\'\-\.\/\s]+$/',
                            ])
                            ->extraInputAttributes([
                                '@keydown.enter.prevent' => '$event.target.blur()',
                            ])
                            ->helperText('Formato interno alfanumérico (ej. 13211\'CBF150\'STD). El lector USB envía Enter al escanear.'),
                        Select::make('unit_type')
                            ->label('Tipo de unidad')
                            ->options(DisplayLabels::unitTypes())
                            ->required(),
                    ])
                    ->columns(2),
                Section::make('Precios y stock')
                    ->schema([
                        TextInput::make('purchase_price')
                            ->label('Precio compra')
                            ->required()
                            ->numeric()
                            ->prefix('S/')
                            ->minValue(0),
                        TextInput::make('sale_price')
                            ->label('Precio venta')
                            ->required()
                            ->numeric()
                            ->prefix('S/')
                            ->minValue(0),
                        TextInput::make('stock')
                            ->label('Stock actual')
                            ->required()
                            ->integer()
                            ->default(0)
                            ->minValue(0)
                            ->disabled(fn (?Product $record): bool => $record !== null)
                            ->dehydrated(fn (?Product $record): bool => $record === null)
                            ->helperText(fn (?Product $record): ?string => $record ? 'El stock se ajusta por recepciones, ventas o despacho (observer).' : null),
                        TextInput::make('stock_min')
                            ->label('Stock mínimo (alerta)')
                            ->required()
                            ->integer()
                            ->default(5)
                            ->minValue(0),
                        LivewireField::make(ProductStockAdjustment::class)
                            ->data(fn (?Product $record): array => [
                                'productId' => (int) $record?->id,
                            ])
                            ->visible(fn (?Product $record): bool => $record !== null)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
