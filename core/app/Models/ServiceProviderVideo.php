<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceProviderVideo extends Model
{
    protected $fillable = [
        'user_id',
        'video_path',
        'thumbnail',
        'status',
        'remarks',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
