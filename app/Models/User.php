<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\UserNotify;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, UserNotify;

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'ver_code',
        'balance',
        'kyc_data'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'kyc_data'          => 'object',
        'ver_code_send_at'  => 'datetime',
        'educations'        => 'object',
        'skills'            => 'object'
    ];


    public function loginLogs()
    {
        return $this->hasMany(UserLogin::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class)->orderBy('id', 'desc');
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class)->where('status', '!=', Status::PAYMENT_INITIATE);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class)->where('status', '!=', Status::PAYMENT_INITIATE);
    }

    public function tickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function fullname(): Attribute
    {
        return new Attribute(
            get: fn() => $this->firstname . ' ' . $this->lastname,
        );
    }

    public function mobileNumber(): Attribute
    {
        return new Attribute(
            get: fn() => $this->dial_code . $this->mobile,
        );
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function portfolios()
    {
        return $this->hasMany(UserPortfolio::class);
    }

    // SCOPES
    public function scopeActive($query)
    {
        return $query->where('status', Status::USER_ACTIVE)->where('ev', Status::VERIFIED)->where('sv', Status::VERIFIED);
    }

    public function scopeBanned($query)
    {
        return $query->where('status', Status::USER_BAN);
    }

    public function scopeEmailUnverified($query)
    {
        return $query->where('ev', Status::UNVERIFIED);
    }

    public function scopeMobileUnverified($query)
    {
        return $query->where('sv', Status::UNVERIFIED);
    }

    public function scopeKycUnverified($query)
    {
        return $query->where('kv', Status::KYC_UNVERIFIED);
    }

    public function scopeKycPending($query)
    {
        return $query->where('kv', Status::KYC_PENDING);
    }

    public function scopeEmailVerified($query)
    {
        return $query->where('ev', Status::VERIFIED);
    }

    public function scopeMobileVerified($query)
    {
        return $query->where('sv', Status::VERIFIED);
    }

    public function scopeWithBalance($query)
    {
        return $query->where('balance', '>', 0);
    }

    public function deviceTokens()
    {
        return $this->hasMany(DeviceToken::class);
    }
    public function videos()
    {
        return $this->hasMany(ServiceProviderVideo::class);
    }
    public function kyc()
    {
        return $this->hasOne(KycVerification::class);
    }
    public function level()
    {
        return $this->belongsTo(ServiceProviderLevel::class, 'level_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Assign level 0 automatically
            $user->level_id = ServiceProviderLevel::orderBy('priority')->first()->id ?? 1;
        });
    }

    public function determineLevel()
    {
        $levels = \App\Models\ServiceProviderLevel::orderBy('priority')->get();
        $eligibleLevel = null;

        foreach ($levels as $level) {
            if (
                $this->completed_bookings_count >= $level->min_completed_bookings &&
                $this->positive_reviews_count >= $level->min_positive_reviews &&
                $this->average_rating >= $level->min_rating &&
                $this->on_time_percentage >= $level->min_on_time_pct &&
                ($level->no_unresolved_complaints ? $this->unresolved_complaints_count == 0 : true)
            ) {
                $eligibleLevel = $level;
            }
        }

        return $eligibleLevel; // ServiceProviderLevel model or null
    }

    /**
     * Evaluate this user and update their level if needed
     */
    public function evaluateLevel()
    {
        $level = $this->determineLevel();
        if ($level && $this->level_id !== $level->id) {
            $oldLevel = $this->level ? $this->level->name : 'None';
            $this->level_id = $level->id;
            $this->save();
            return "Level changed: {$oldLevel} → {$level->name}";
        }

        return null; // no change
    }
}
