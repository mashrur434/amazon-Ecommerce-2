<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan',
        'amount',
        'payment_method',
        'status',
    ];

    /**
     * A subscription belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function isExpired()
{
    return $this->expires_at && now()->greaterThan($this->expires_at);
}

    /**
     * Check if subscription is active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if plan is monthly
     */
    public function isMonthly()
    {
        return $this->plan === 'monthly';
    }

    /**
     * Check if plan is yearly
     */
    public function isYearly()
    {
        return $this->plan === 'yearly';
    }
}
