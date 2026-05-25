<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ReceptionDetail
 *
 * @property int $id
 * @property int $reception_id
 * @property int $product_id
 * @property int $quantity
 * @property float $purchase_price
 * @property Product $product
 * @property Reception $reception
 */
class ReceptionDetail extends Model
{
    protected $table = 'reception_details';

    public $timestamps = false;

    protected $casts = [
        'reception_id' => 'int',
        'product_id' => 'int',
        'quantity' => 'int',
        'purchase_price' => 'float',
    ];

    protected $fillable = [
        'reception_id',
        'product_id',
        'quantity',
        'purchase_price',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function reception()
    {
        return $this->belongsTo(Reception::class);
    }
}
