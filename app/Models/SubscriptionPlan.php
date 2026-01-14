<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
      use HasFactory;

            protected $fillable = [
                'name',
                'monthly_price',
                'yearly_price',
                'storage_limit_mb',
                'branch_limit',
                'dentist_limit',
                'features',
    ];
 public function clinics()
    {
        return $this->hasMany(Clinic::class);
    }

}
