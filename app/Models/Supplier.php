<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;

    use SoftDeletes;

    protected $fillable = ['name', 'document', 'contact'];

    public function consignments()
    {
        return $this->hasMany(Consignment::class);
    }
}
