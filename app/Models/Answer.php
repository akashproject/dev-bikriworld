<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Answer extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $primaryKey = 'id';

    protected $fillable = [
        'question_id',
        'icon',
        'name',
        'excerpt',
        'description',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
