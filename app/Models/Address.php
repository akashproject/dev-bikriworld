<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Address extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'user_id',
        'name',
        'mobile',
        'address',
        'city',
        'state',
        'zipcode',
        'country',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
