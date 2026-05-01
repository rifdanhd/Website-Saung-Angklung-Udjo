<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promo extends Model
{
    protected $fillable = [
        'name', 'code', 'type', 'description',
        'discount_type', 'discount_value',
        'min_purchase', 'max_discount',
        'quota', 'used_count',
        'start_date', 'end_date',
        'is_active', 'banner_image', 'applicable_to',
    ];

    protected $casts = [
        'start_date'     => 'date',
        'end_date'       => 'date',
        'is_active'      => 'boolean',
        'applicable_to'  => 'array',
        'discount_value' => 'decimal:2',
        'min_purchase'   => 'decimal:2',
        'max_discount'   => 'decimal:2',
    ];

    /* ── Relations ── */
    public function claims(): HasMany
    {
        return $this->hasMany(PromoClaim::class);
    }

    /* ── Scopes ── */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('start_date', '<=', now())
                     ->where('end_date', '>=', now());
    }

    /* ── Helpers ── */
    public function isExpired(): bool
    {
        return $this->end_date->isPast();
    }

    public function isQuotaFull(): bool
    {
        return $this->quota !== null && $this->used_count >= $this->quota;
    }

    public function remainingQuota(): ?int
    {
        return $this->quota ? max(0, $this->quota - $this->used_count) : null;
    }

    public function typeLabel(): string
    {
        return match($this->type) {
            'voucher'    => 'Voucher Diskon',
            'b1g1'       => 'Buy 1 Get 1',
            'early_bird' => 'Early Bird',
            'bundling'   => 'Paket Bundling',
            default      => 'Lainnya',
        };
    }

    public function discountLabel(): string
    {
        if ($this->discount_type === 'percent') {
            return $this->discount_value . '%';
        }
        return 'Rp ' . number_format($this->discount_value, 0, ',', '.');
    }

    public function statusBadge(): string
    {
        if (!$this->is_active) return 'nonaktif';
        if ($this->isExpired()) return 'kadaluarsa';
        if ($this->isQuotaFull()) return 'habis';
        if ($this->start_date->isFuture()) return 'belum_mulai';
        return 'aktif';
    }
}