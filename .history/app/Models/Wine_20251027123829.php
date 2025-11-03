<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wine extends Model
{
    protected $fillable = [
        'name',
        'subtitle',
        'description',
        'tasting_notes',
        'type',
        'origin_country',
        'producer',
        'alcohol'
    ];

    public function packs()
    {
        return $this->hasMany(WinePack::class);
    }
}
