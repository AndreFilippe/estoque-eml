<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['product_id', 'isbn', 'author', 'publisher'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
