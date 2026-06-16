<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Configuration extends Model
{
    use HasFactory, HasUuids;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'device_id',
        'attributes',
        'price',
        'status',
        'created_at',
    ];

    protected $casts = [
        'attributes' => 'array',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
