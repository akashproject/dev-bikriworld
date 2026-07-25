<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Order extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    protected $fillable = [
        'uuid',
        'order_id',
        'type',
        'user_id',
        'amount',
        'discount',
        'coupon_discount',
        'coupon_id',
        'payment_id',
        'payment_mode',
        'payment_status',
        'delivery_status',
        'address_id',
        'status',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function scopeSuccess($query)
    {
        return $query->where('status', 'success');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeBuy($query)
    {
        return $query->where('type', 'buy');
    }

    public function scopeSell($query)
    {
        return $query->where('type', 'sell');
    }

    public function scopeWithUser($query)
    {
        return $query->with('user');
    }

    public function scopeWithOrderItems($query)
    {
        return $query->with('orderItems');
    }

    public function scopeWithAddress($query)
    {
        return $query->with('address');
    }

    public function scopeWithCoupon($query)
    {
        return $query->with('coupon');
    }

    public function scopeWithPayment($query)
    {
        return $query->with('payment');
    }

    public function scopeWithAll($query)
    {
        return $query->with('user', 'orderItems', 'address', 'coupon', 'payment');
    }
}
