<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;

    use SoftDeletes;

    protected $fillable = ['name', 'sku', 'price', 'type', 'category'];

    public function book()
    {
        return $this->hasOne(Book::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function getStockAttribute()
    {
        return $this->stockForSeller(null);
    }

    public function stockForSeller(?int $sellerId = null)
    {
        $query = $this->stockMovements()->where('seller_id', $sellerId);
        
        return $query->clone()->where('type', 'entry')->sum('quantity') -
               $query->clone()->where('type', 'exit')->sum('quantity') +
               $query->clone()->where('type', 'adjustment')->sum('quantity');
    }
}
