<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\Variation;

class Configuration extends Model
{
    //
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function variations()
    {
        return $this->hasMany(Variation::class);
    }
   
}
