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
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class Sale
 *
 * @property int $id
 * @property int $user_id
 * @property Carbon $date
 * @property float $total
 * @property string $type
 * @property string $payment_method
 * @property string|null $customer_name
 * @property string|null $customer_document
 * @property User $user
 * @property Invoice|null $invoice
 * @property Collection|SaleDetail[] $sale_details
 */
class Sale extends Model
{
    protected $table = 'sales';

    public $timestamps = false;

    protected $casts = [
        'user_id' => 'int',
        'date' => 'datetime',
        'total' => 'float',
    ];

    protected $fillable = [
        'user_id',
        'date',
        'total',
        'type',
        'payment_method',
        'customer_name',
        'customer_document',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function sale_details(): HasMany
    {
        return $this->saleDetails();
    }
}
