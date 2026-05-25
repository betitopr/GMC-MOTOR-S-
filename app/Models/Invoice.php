<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Invoice
 *
 * @property int $id
 * @property int $sale_id
 * @property string $type
 * @property string $serial_number
 * @property Carbon $generated_at
 * @property bool $printed
 * @property Sale $sale
 */
class Invoice extends Model
{
    protected $table = 'invoices';

    public $timestamps = false;

    protected $casts = [
        'sale_id' => 'int',
        'generated_at' => 'datetime',
        'printed' => 'bool',
    ];

    protected $fillable = [
        'sale_id',
        'type',
        'serial_number',
        'generated_at',
        'printed',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
