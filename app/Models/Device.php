<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Device extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    
    protected $fillable = [
        'item_id',
        'title',
        'slug',
        'excerpt',
        'description',
        'max_price',
        'faqs',
        'template',
        'meta_title',
        'meta_description',
        'schema',
        'robots',
        'utm_campaign',
        'utm_source',
        'lead_type',
        'status',
        'enable_otp',
        'question_set_id',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function configurations()
    {
        return $this->hasMany(Configuration::class);
    }

    public function questionSet()
    {
        return $this->belongsTo(QuestionSet::class, 'question_set_id');
    }

    public function conditions()
    {
        return $this->hasMany(Condition::class);
    }

    /**
     * Calculate the actual price of the device based on selected answers.
     *
     * @param array $answerIds
     * @param float|null $basePrice Custom base price (defaults to device's max_price)
     * @return float
     */
    public function calculatePrice(array $answerIds, $basePrice = null)
    {
        $price = $basePrice !== null ? $basePrice : $this->max_price;

        $conditions = $this->conditions()->whereIn('answer_id', $answerIds)->get();

        foreach ($conditions as $condition) {
            $value = $condition->price;
            switch ($condition->operator) {
                case 'sum':
                    $price += $value;
                    break;
                case 'subtract':
                case 'substract':
                    $price -= $value;
                    break;
                case 'multiply':
                    $price *= $value;
                    break;
                case 'divide':
                case 'division':
                    if ($value != 0) {
                        $price /= $value;
                    }
                    break;
            }
        }

        return max(0, $price);
    }
}
