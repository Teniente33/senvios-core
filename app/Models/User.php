<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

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
        'company',
        'email',
        'phone',
        'password',
        'pricing_profiles',
        'notification_preferences',
        'print_format',
        'print_order_detail',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'api_token_hash',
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
            'pricing_profiles' => 'array',
            'notification_preferences' => 'array',
            'print_order_detail' => 'boolean',
            'api_token_created_at' => 'datetime',
        ];
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function storeIntegrations(): HasMany
    {
        return $this->hasMany(StoreIntegration::class);
    }

    public function extraCharges(): HasMany
    {
        return $this->hasMany(ExtraCharge::class);
    }

    public function pickups(): HasMany
    {
        return $this->hasMany(Pickup::class);
    }

    public function teamMembers(): HasMany
    {
        return $this->hasMany(TeamMember::class, 'owner_id');
    }

    public function brand(): HasOne
    {
        return $this->hasOne(Brand::class);
    }

    public function billingProfile(): HasOne
    {
        return $this->hasOne(BillingProfile::class);
    }

    /**
     * Genera una API key para la API de consumo y guarda solo su hash.
     */
    public function generateApiToken(): string
    {
        $plain = 'snv_' . bin2hex(random_bytes(24));

        $this->forceFill([
            'api_token_hash' => hash('sha256', $plain),
            'api_token_last4' => substr($plain, -4),
            'api_token_created_at' => now(),
        ])->save();

        return $plain;
    }

    public function revokeApiToken(): void
    {
        $this->forceFill([
            'api_token_hash' => null,
            'api_token_last4' => null,
            'api_token_created_at' => null,
        ])->save();
    }

    public function apiTokenHint(): ?string
    {
        return $this->api_token_last4 ? '••••' . $this->api_token_last4 : null;
    }
}
