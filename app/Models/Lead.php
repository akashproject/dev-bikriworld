<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Lead extends Model
{
    use HasFactory,SoftDeletes,HasUuids;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','first_name','last_name','mobile','email','state_id','city','pincode','lead_type','utm_source','utm_campaign','utm_device','utm_creative','utm_adgroup','utm_content','utm_adset','store_area','ref_code','source_url','crm_response','crm_status','otp_status','whatsapp_status','created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
