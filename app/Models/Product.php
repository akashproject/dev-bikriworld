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

    /**
     * Get the list of unique attributes from the product's available (status = 1) variants.
     *
     * @return array
     */
    public function getAvailableAttributes()
    {
        $attributes = [];
        $availableVariants = $this->variants()->where('status', '1')->get();
        
        foreach ($availableVariants as $variant) {
            if ($variant->attributes) {
                foreach ($variant->attributes as $key => $value) {
                    $attributes[] = $key;
                }
            }
        }

        return array_values(array_unique($attributes));
    }

    /**
     * Get the mapped options (attribute names to unique values) from the product's available (status = 1) variants.
     *
     * @return array
     */
    public function getAvailableOptions()
    {
        $options = [];
        $availableVariants = $this->variants()->where('status', '1')->get();

        foreach ($availableVariants as $variant) {
            if ($variant->attributes) {
                foreach ($variant->attributes as $key => $value) {
                    $options[$key][] = $value;
                }
            }
        }

        foreach ($options as $key => $values) {
            $options[$key] = array_values(array_unique($values));
        }

        return $options;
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
