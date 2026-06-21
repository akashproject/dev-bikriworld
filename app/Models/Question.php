<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Question extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $primaryKey = 'id';

    protected $fillable = [
        'set_id',
        'name',
        'excerpt',
        'description',
        'type',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function questionSet()
    {
        return $this->belongsTo(QuestionSet::class, 'set_id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'question_id');
    }
}
