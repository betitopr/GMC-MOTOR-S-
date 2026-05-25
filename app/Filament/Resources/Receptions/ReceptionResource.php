<?php

namespace App\Filament\Resources\Receptions;

use App\Filament\Resources\Receptions\Pages\CreateReception;
use App\Filament\Resources\Receptions\Pages\ListReceptions;
use App\Filament\Resources\Receptions\Schemas\ReceptionForm;
use App\Filament\Resources\Receptions\Tables\ReceptionsTable;
use App\Models\Reception;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ReceptionResource extends Resource
{
    protected static ?string $model = Reception::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowDownTray;

    protected static string|UnitEnum|null $navigationGroup = 'Inventario';

    protected static ?int $navigationSort = 20;

    protected static ?string $modelLabel = 'recepción';

    protected static ?string $pluralModelLabel = 'recepciones';

    public static function form(Schema $schema): Schema
    {
        return ReceptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReceptionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReceptions::route('/'),
            'create' => CreateReception::route('/create'),
        ];
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof Reception ? 'Recepción #'.$record->id : null;
    }
}
