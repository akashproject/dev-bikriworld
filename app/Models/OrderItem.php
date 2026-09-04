<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class OrderItem extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    protected $fillable = [
        'uuid',
        'order_id',
        'product_id',
        'item_id',
        'variation_id',
        'quantity',
        'price',
        'discount',
        'status',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function variation()
    {
        return $this->belongsTo(Variation::class);
    }

    public function variant()
    {
        return $this->belongsTo(Variant::class, 'variation_id');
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

    public function scopeWithOrder($query)
    {
        return $query->with('order');
    }

    public function scopeWithItem($query)
    {
        return $query->with('item');
    }

    public function scopeWithVariation($query)
    {
        return $query->with('variation');
    }

    public function scopeWithAll($query)
    {
        return $query->with('order', 'item', 'variation');
    }
}
