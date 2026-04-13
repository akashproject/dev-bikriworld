<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Adpage extends Model
{
    //
    use HasFactory,SoftDeletes,HasUuids;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','name','slug','featured_image','banner_image','description','template','title','enable_otp','meta_description','schema','robots','utm_campaign','utm_source','lead_type','status','created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
