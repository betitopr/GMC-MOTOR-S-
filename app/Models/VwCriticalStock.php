<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class VwCriticalStock
 *
 * @property int $id
 * @property string $name
 * @property string|null $barcode
 * @property string $category
 * @property int $stock
 * @property int $stock_min
 * @property int $units_needed
 * @property string|null $suggested_supplier
 */
class VwCriticalStock extends Model
{
    protected $table = 'vw_critical_stock';

    public $incrementing = false;

    public $timestamps = false;

    protected $casts = [
        'id' => 'int',
        'stock' => 'int',
        'stock_min' => 'int',
        'units_needed' => 'int',
    ];

    protected $fillable = [
        'id',
        'name',
        'barcode',
        'category',
        'stock',
        'stock_min',
        'units_needed',
        'suggested_supplier',
    ];
}
