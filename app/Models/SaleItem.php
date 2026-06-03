<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'price',
        'is_consigned'
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
