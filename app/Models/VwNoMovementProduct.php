<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VwNoMovementProduct
 *
 * @property int $id
 * @property string $name
 * @property string|null $barcode
 * @property string $category
 * @property int $stock
 * @property Carbon|null $created_at
 * @property int|null $days_in_system
 * @property float $sale_price
 * @property float $stock_value_at_risk
 */
class VwNoMovementProduct extends Model
{
    protected $table = 'vw_no_movement_products';

    public $incrementing = false;

    public $timestamps = false;

    protected $casts = [
        'id' => 'int',
        'stock' => 'int',
        'days_in_system' => 'int',
        'sale_price' => 'float',
        'stock_value_at_risk' => 'float',
    ];

    protected $fillable = [
        'id',
        'name',
        'barcode',
        'category',
        'stock',
        'days_in_system',
        'sale_price',
        'stock_value_at_risk',
    ];
}
