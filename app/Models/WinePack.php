<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WinePack extends Model
{
    protected $fillable = [
        'wine_id',
        'pack_size',
        'price_per_bottle'
    ];

    public function wine()
    {
        return $this->belongsTo(Wine::class);
    }

    public function getTotalPriceAttribute()
    {
        return $this->pack_size * $this->price_per_bottle;
    }
}
