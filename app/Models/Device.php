<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Device extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    
    protected $fillable = [
        'item_id',
        'title',
        'slug',
        'excerpt',
        'description',
        'max_price',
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

    public function configurations()
    {
        return $this->hasMany(Configuration::class);
    }
}
