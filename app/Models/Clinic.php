<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'subscription_plan_id',
        'subscription_status',
        'trial_ends_at',
        'storage_used_mb',
    ];
    public function subscriptionPlan()
        {
            return $this->belongsTo(SubscriptionPlan::class);
        }

        public function users()
        {
            return $this->hasMany(User::class);
        }
}
