<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Variant extends Model
{
    use HasFactory, HasUuids;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'product_id',
        'sku',
        'attributes',
        'price',
        'sale_price',
        'stock',
        'featured_image',
        'video',
        'status',
        'created_at',
    ];

    protected $casts = [
        'attributes' => 'array',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Loop until unique SKU found
            do {
                $sku = 'VAR-' . strtoupper(randomString(8));
            } while (self::where('sku', $sku)->exists());

            $model->sku = $sku;
        });
    }
}