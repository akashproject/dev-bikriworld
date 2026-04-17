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
        'configuration_id',
        'name',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function configuration()
    {
        return $this->belongsTo(Configuration::class);
    }
}
