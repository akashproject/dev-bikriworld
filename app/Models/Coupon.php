<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Coupon extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'code',
        'description',
        'discount_type',
        'amount',
        'max_amount',
        'start_date',
        'expire_date',
        'usage_limit',
        'status',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
