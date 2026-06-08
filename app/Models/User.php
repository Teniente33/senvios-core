<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Wallet;
use App\Models\WalletRecharge;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Wallet principal del usuario
     */
    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);

    }

    /**
     * Solicitudes de recarga realizadas por el usuario
     */
    public function recharges(): HasMany
    {
        return $this->hasMany(
            WalletRecharge::class
        );
    }

    /**
     * Recargas aprobadas por este usuario (super-admin)
     */
    public function approvedRecharges()
    {
        return $this->hasMany(
            WalletRecharge::class,
            'approved_by'
        );
    }



}
