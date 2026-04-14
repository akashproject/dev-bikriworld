<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Brand extends Model
{
    //
    use HasFactory,SoftDeletes,HasUuids;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','category_id','name','title','slug','excerpt','description','featured_image','banner_image','meta_title','meta_description','schema','robots','utm_campaign','utm_source','lead_type','status','enable_otp','created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
