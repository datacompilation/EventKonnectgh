<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceProviderLevel extends Model
{
    protected $fillable = [
        'id',
        'name',
        'label',
        'badge_icon',
        'min_completed_bookings',
        'min_positive_reviews',
        'min_rating',
        'min_on_time_pct',
        'no_unresolved_complaints',
        'required_response_within_hours',
        'privileges',
        'priority'
    ];

    protected $casts = [
        'privileges' => 'array',
        'no_unresolved_complaints' => 'boolean',
    ];

    public $incrementing = true;
    protected $keyType = 'int';
}
