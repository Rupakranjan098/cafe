<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'title',
        'description',
        'discount_type',
        'discount_amount',
        'min_spend',
        'max_discount',
        'start_date',
        'end_date',
        'usage_limit',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'discount_amount' => 'decimal:2',
        'min_spend' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function isValidFor($amount): bool
    {
        if (!$this->is_active) return false;
        if ($this->start_date && now()->lt($this->start_date)) return false;
        if ($this->end_date && now()->gt($this->end_date)) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        if ($this->min_spend && $amount < $this->min_spend) return false;
        return true;
    }

    public function calculateDiscount($amount): float
    {
        if ($this->discount_type === 'percentage') {
            $discount = ($amount * $this->discount_amount) / 100;
            if ($this->max_discount && $discount > $this->max_discount) {
                return (float)$this->max_discount;
            }
            return (float)$discount;
        }
        return (float) min($this->discount_amount, $amount);
    }
}
