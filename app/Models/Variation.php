<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Variation extends Model
{
    //
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'attribute_id',
        'name',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }
}
