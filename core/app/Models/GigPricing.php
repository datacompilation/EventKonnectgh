<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GigPricing extends Model
{
     public function gig()
    {
        return $this->belongsTo(Gig::class);
    }
    
    protected $casts = [
        'pricing_data' => 'object',
    ];
}
