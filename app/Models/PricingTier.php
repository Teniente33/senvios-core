<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingTier extends Model
{
    protected $table = 'pricing_tiers';

    protected $fillable = [
        'code',
        'name',
        'factor',
        'description',
        'requires_authorization',
        'is_active',
    ];
}
