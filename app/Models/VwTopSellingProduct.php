<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class VwTopSellingProduct
 *
 * @property int $id
 * @property string $name
 * @property string|null $barcode
 * @property string $category
 * @property float|null $total_sold
 * @property float|null $total_revenue
 */
class VwTopSellingProduct extends Model
{
    protected $table = 'vw_top_selling_products';

    public $incrementing = false;

    public $timestamps = false;

    protected $casts = [
        'id' => 'int',
        'total_sold' => 'float',
        'total_revenue' => 'float',
    ];

    protected $fillable = [
        'id',
        'name',
        'barcode',
        'category',
        'total_sold',
        'total_revenue',
    ];
}
