<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StockMovement
 *
 * @property int $id
 * @property int $product_id
 * @property int $user_id
 * @property string $type
 * @property int $quantity
 * @property string $reference_type
 * @property int|null $reference_id
 * @property Carbon $date
 * @property string|null $notes
 * @property Product $product
 * @property User $user
 */
class StockMovement extends Model
{
    protected $table = 'stock_movements';

    public $timestamps = false;

    protected $casts = [
        'product_id' => 'int',
        'user_id' => 'int',
        'quantity' => 'int',
        'reference_id' => 'int',
        'date' => 'datetime',
    ];

    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'quantity',
        'reference_type',
        'reference_id',
        'date',
        'notes',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
