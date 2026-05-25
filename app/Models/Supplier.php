<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Supplier
 *
 * @property int $id
 * @property string $name
 * @property string|null $contact
 * @property string|null $phone
 * @property Collection|Reception[] $receptions
 */
class Supplier extends Model
{
    protected $table = 'suppliers';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'contact',
        'phone',
    ];

    public function receptions()
    {
        return $this->hasMany(Reception::class);
    }
}
