<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Condition extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id';

    protected $fillable = [
        'category_id',
        'brand_id',
        'device_id',
        'answer_id',
        'operator',
        'price',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function answer()
    {
        return $this->belongsTo(Answer::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
