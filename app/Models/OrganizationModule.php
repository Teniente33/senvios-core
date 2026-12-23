<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationModule extends Model
{
    protected $fillable = [
        'organization',
        'module',
        'enabled',
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];
}