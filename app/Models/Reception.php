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
 * Class Reception
 *
 * @property int $id
 * @property int $supplier_id
 * @property int $user_id
 * @property Carbon $date
 * @property string|null $notes
 * @property Supplier $supplier
 * @property User $user
 * @property Collection|ReceptionDetail[] $reception_details
 */
class Reception extends Model
{
    protected $table = 'receptions';

    public $timestamps = false;

    protected $casts = [
        'supplier_id' => 'int',
        'user_id' => 'int',
        'date' => 'datetime',
    ];

    protected $fillable = [
        'supplier_id',
        'user_id',
        'date',
        'notes',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function receptionDetails(): HasMany
    {
        return $this->hasMany(ReceptionDetail::class);
    }

    public function reception_details(): HasMany
    {
        return $this->receptionDetails();
    }
}
