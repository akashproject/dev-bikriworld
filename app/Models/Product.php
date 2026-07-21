<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Product extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    
    protected $fillable = [
       'item_id',
        'sku',
        'title',
        'slug',
        'excerpt',
        'description',
        'specification',
        'mrp',
        'featured_image',
        'review_count',
        'rating',
        'faqs',
        'template',
        'meta_title',
        'meta_description',
        'schema',
        'robots',
        'utm_campaign',
        'utm_source',
        'lead_type',
        'status',
        'enable_otp',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function variants()
    {
        return $this->hasMany(Variant::class);
    }

    public function getLowestPrice()
    {
        return $this->variants()->whereNotNull('price')->min('price');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {

            // Loop until unique SKU found
            do {
                $sku = 'sku-'.strtoupper(randomString(8));
            } while (self::where('sku', $sku)->exists());

            // Assign SKU before saving
            $model->sku = $sku;
        });
    }
}
