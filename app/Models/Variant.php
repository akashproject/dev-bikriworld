<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Variant extends Model
{
    use HasFactory,SoftDeletes,HasUuids;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','product_id','sku','attributes','price','sale_price','stock','featured_image','video','status','created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}