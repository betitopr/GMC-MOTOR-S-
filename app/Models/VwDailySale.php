<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VwDailySale
 *
 * @property Carbon|null $day
 * @property int $total_transactions
 * @property float|null $total_revenue
 * @property float|null $avg_ticket
 * @property float|null $boletas_revenue
 * @property float|null $facturas_revenue
 * @property float|null $quick_revenue
 * @property int $boletas_count
 * @property int $facturas_count
 * @property int $quick_count
 */
class VwDailySale extends Model
{
    protected $table = 'vw_daily_sales';

    public $incrementing = false;

    public $timestamps = false;

    protected $casts = [
        'day' => 'datetime',
        'total_transactions' => 'int',
        'total_revenue' => 'float',
        'avg_ticket' => 'float',
        'boletas_revenue' => 'float',
        'facturas_revenue' => 'float',
        'quick_revenue' => 'float',
        'boletas_count' => 'int',
        'facturas_count' => 'int',
        'quick_count' => 'int',
    ];

    protected $fillable = [
        'day',
        'total_transactions',
        'total_revenue',
        'avg_ticket',
        'boletas_revenue',
        'facturas_revenue',
        'quick_revenue',
        'boletas_count',
        'facturas_count',
        'quick_count',
    ];
}
