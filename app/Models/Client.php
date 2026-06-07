<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'client_type',
        'legal_name',
        'tax_id',
        'email',
        'phone',
        'default_rate_tier_id',
        'status',
    ];

    public function contacts()
    {
        return $this->hasMany(ClientContact::class);
    }

    public function clientAddresses()
    {
        return $this->hasMany(ClientAddress::class);
    }

    public function addresses()
    {
        return $this->belongsToMany(Address::class, 'client_addresses')
            ->withPivot(['label', 'is_default'])
            ->withTimestamps();
    }
    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getTaxIdFormattedAttribute()
    {
        return strtoupper($this->tax_id ?? '');
    }
    public function documents()
    {
        return $this->hasMany(ClientDocument::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->client_type === 'business' ? 'Persona Moral' : 'Persona Física';
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'active' ? 'Activo' : 'Inactivo';
    }
}
