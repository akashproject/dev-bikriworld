<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Series extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'title',
        'slug',
        'excerpt',
        'description',
        'featured_image',
        'banner_image',
        'meta_title',
        'meta_description',
        'schema',
        'utm_campaign',
        'utm_source',
        'lead_type',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
