<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'wine_pack_id',
        'quantity',
        'total_price'
    ];

    public function pack()
    {
        return $this->belongsTo(WinePack::class, 'wine_pack_id');
    }
}
