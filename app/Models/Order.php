<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'order_type',
        'customer_name',
        'customer_email',
        'customer_phone',
        'delivery_address',
        'delivery_city',
        'delivery_postal_code',
        'delivery_notes',
        'subtotal',
        'tax_amount',
        'delivery_fee',
        'discount_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'coupon_id',
        'notes',
        'estimated_delivery_time',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Dynamic aliases for high compatibility
    public function getStatusAttribute() { return $this->order_status; }
    public function setStatusAttribute($value) { $this->attributes['order_status'] = $value; }
    public function getTotalAttribute() { return $this->total_amount; }
    public function setTotalAttribute($value) { $this->attributes['total_amount'] = $value; }
    public function getTaxAttribute() { return $this->tax_amount; }
    public function setTaxAttribute($value) { $this->attributes['tax_amount'] = $value; }
    public function getDiscountAttribute() { return $this->discount_amount; }
    public function setDiscountAttribute($value) { $this->attributes['discount_amount'] = $value; }
    public function getDeliveryTypeAttribute() { return $this->order_type; }
    public function setDeliveryTypeAttribute($value) { $this->attributes['order_type'] = $value; }
}
