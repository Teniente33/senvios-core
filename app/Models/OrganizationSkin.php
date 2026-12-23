<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationSkin extends Model
{
    protected $fillable = [
        'organization',
        'skin',
    ];
}
