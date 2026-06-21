<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class QuestionSet extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'excerpt',
        'description',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'set_id');
    }
}
