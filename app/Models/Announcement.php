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
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function scopeActive(Builder $query): Builder
    {
        $now = now();

        return $query
            ->where('is_active', true)
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            });
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type]['label'] ?? 'Información';
    }

    public function typeIcon(): string
    {
        return self::TYPES[$this->type]['icon'] ?? 'fa-circle-info';
    }

    public function isScheduled(): bool
    {
        return $this->starts_at && $this->starts_at->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->ends_at && $this->ends_at->isPast();
    }

    public function isLive(): bool
    {
        return $this->is_active && ! $this->isScheduled() && ! $this->isExpired();
    }

    public function statusLabel(): string
    {
        if (! $this->is_active) {
            return 'Inactivo';
        }

        if ($this->isScheduled()) {
            return 'Programado';
        }

        if ($this->isExpired()) {
            return 'Vencido';
        }

        return 'Activo';
    }

    public function statusClass(): string
    {
        if (! $this->is_active) {
            return 'cancelled';
        }

        if ($this->isScheduled()) {
            return 'scheduled';
        }

        if ($this->isExpired()) {
            return 'expired';
        }

        return 'paid';
    }

    public function validityText(): string
    {
        if (! $this->starts_at && ! $this->ends_at) {
            return 'Permanente';
        }

        $from = $this->starts_at?->format('d/m/Y H:i') ?? 'Ahora';
        $to = $this->ends_at?->format('d/m/Y H:i') ?? 'Sin fin';

        return $from.' → '.$to;
    }
}
