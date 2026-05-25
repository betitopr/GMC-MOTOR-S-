<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Product
 *
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property string|null $description
 * @property string|null $barcode
 * @property string $unit_type
 * @property float $purchase_price
 * @property float $sale_price
 * @property int $stock
 * @property int $stock_min
 * @property Carbon|null $created_at
 * @property Category $category
 * @property Collection|ReceptionDetail[] $reception_details
 * @property Collection|SaleDetail[] $sale_details
 * @property Collection|StockMovement[] $stock_movements
 */
class Product extends Model
{
    protected $table = 'products';

    public $timestamps = false;

    /**
     * Contexto para el asiento de stock (lo asignan los servicios antes de mutar stock).
     *
     * @var array{user_id: int, reference_type: string, reference_id: ?int, notes?: ?string}|null
     */
    public ?array $stockChangeContext = null;

    protected $casts = [
        'category_id' => 'int',
        'purchase_price' => 'float',
        'sale_price' => 'float',
        'stock' => 'int',
        'stock_min' => 'int',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'barcode',
        'unit_type',
        'purchase_price',
        'sale_price',
        'stock',
        'stock_min',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function receptionDetails(): HasMany
    {
        return $this->hasMany(ReceptionDetail::class);
    }

    public function reception_details(): HasMany
    {
        return $this->receptionDetails();
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function sale_details(): HasMany
    {
        return $this->saleDetails();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stock_movements(): HasMany
    {
        return $this->stockMovements();
    }
}
