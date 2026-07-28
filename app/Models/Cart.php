<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Cart extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'carts';

    protected $fillable = [
        'uuid',
        'user_id',
        'session_id',
        'product_id',
        'variant_id',
        'variation_id',
        'quantity',
        'price',
        'discount',
        'options',
    ];

    protected $casts = [
        'options' => 'array',
        'quantity' => 'integer',
        'price' => 'float',
        'discount' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(Variant::class, 'variant_id');
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Helper method to get DB cart items query for current user or session.
     */
    public static function getCartItemsQuery()
    {
        $userId = Auth::id();
        $sessionId = session()->getId();

        if ($userId) {
            // Transfer any guest session items to user ID
            if ($sessionId) {
                static::where('session_id', $sessionId)
                    ->whereNull('user_id')
                    ->update(['user_id' => $userId]);
            }
            return static::where('user_id', $userId);
        }

        return static::where('session_id', $sessionId)->whereNull('user_id');
    }

    /**
     * Helper method to get formatted/enriched cart items array.
     */
    public static function getEnrichedCart()
    {
        $cartRecords = static::getCartItemsQuery()
            ->with(['product', 'variant'])
            ->get();

        $enrichedCart = [];
        foreach ($cartRecords as $cartRow) {
            $product = $cartRow->product;
            if (!$product) {
                continue;
            }

            $variant = $cartRow->variant;
            if (!$variant && $product->variants()->exists()) {
                $variant = $product->variants()->first();
            }

            $key = $cartRow->product_id;
            $enrichedCart[$key] = [
                'id' => $cartRow->id,
                'cart_id' => $cartRow->id,
                'uuid' => $cartRow->uuid,
                'product_id' => $cartRow->product_id,
                'variant_id' => $cartRow->variant_id ?? $cartRow->variation_id,
                'product' => $product,
                'variant' => $variant,
                'quantity' => (int) $cartRow->quantity,
                'price' => (float) $cartRow->price,
                'options' => $cartRow->options,
            ];
        }

        return $enrichedCart;
    }
}
