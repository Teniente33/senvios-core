<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    public const TYPES = [
        'promo' => ['label' => 'Promoción', 'icon' => 'fa-tags'],
        'aviso' => ['label' => 'Aviso', 'icon' => 'fa-bullhorn'],
        'info' => ['label' => 'Información', 'icon' => 'fa-circle-info'],
    ];

    protected $fillable = [
        'title',
        'message',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type]['label'] ?? 'Información';
    }

    public function typeIcon(): string
    {
        return self::TYPES[$this->type]['icon'] ?? 'fa-circle-info';
    }
}
