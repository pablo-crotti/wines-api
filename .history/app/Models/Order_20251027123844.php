<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_email',
        'club_reference',
        'status'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
