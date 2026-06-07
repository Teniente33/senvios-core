<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'country_id',
        'state_id',
        'municipality_id',
        'postal_code_id',
        'neighborhood_id',
        'street',
        'external_number',
        'internal_number',
        'references',
    ];

    public function clientAddresses()
    {
        return $this->hasMany(ClientAddress::class);
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'client_addresses')
            ->withPivot(['label', 'is_default'])
            ->withTimestamps();
    }
}
