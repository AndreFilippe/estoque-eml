<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashSession extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'user_id',
        'opening_balance',
        'expected_balance',
        'closing_balance',
        'status',
        'opened_at',
        'closed_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transfers()
    {
        return $this->hasMany(CashTransfer::class);
    }
}
