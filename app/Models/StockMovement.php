<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'product_id',
        'quantity',
        'purchase_price',
        'type',
        'origin',
        'observation',
        'user_id',
        'seller_id'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
