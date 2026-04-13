<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Category extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'categories';
    protected $primaryKey = 'id';

    protected $fillable = [
        'icon',
        'name',
        'slug',
        'service',
        'status',
        'order'
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
