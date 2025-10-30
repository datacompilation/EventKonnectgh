<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Sub2category extends Model
{
    use GlobalStatus;

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', Status::SUB2CATEGORY_FEATURED);
    }
    public function scopePopular($query)
    {
        return $query->where('is_popular', Status::SUB2CATEGORY_POPULAR);
    }

    public function gigs()
    {
        return $this->hasMany(Gig::class);
    }

    public function scopeHasGigs($query)
    {
        return $query->whereHas('gigs', function ($q) {
            $q->approved();
        });
    }
}
