<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Variant;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        try {
            $productId = $request->input('product_id');
            $variantId = $request->input('variant_id');
            $quantity = (int) $request->input('quantity', 1);
            if ($quantity < 1) {
                $quantity = 1;
            }
            $options = $request->input('variation') ?? $request->input('options');

            if (!$productId && $variantId) {
                $variant = Variant::find($variantId);
                if ($variant) {
                    $productId = $variant->product_id;
                }
            }

            if (!$productId) {
                return response()->json(['success' => false, 'message' => 'Product ID is required.'], 400);
            }

            $product = Product::find($productId);
            if (!$product) {
                return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
            }

            $variant = null;
            if ($variantId) {
                $variant = Variant::find($variantId);
            }
            if (!$variant && $product->variants()->exists()) {
                $variant = $product->variants()->first();
                if ($variant) {
                    $variantId = $variant->id;
                }
            }

            $price = 0;
            if ($variant) {
                $price = $variant->sale_price ?? $variant->price;
            } else {
                $price = $product->sale_price ?? $product->price ?? 0;
            }

            $userId = Auth::id();
            $sessionId = session()->getId();

            $query = Cart::where('product_id', $productId);
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId)->whereNull('user_id');
            }

            if ($variantId) {
                $query->where(function($q) use ($variantId) {
                    $q->where('variant_id', $variantId)
                      ->orWhere('variation_id', $variantId);
                });
            }

            $cartItem = $query->first();

            if ($cartItem) {
                $cartItem->quantity += $quantity;
                $cartItem->price = $price;
                if ($options) {
                    $cartItem->options = $options;
                }
                $cartItem->save();
            } else {
                Cart::create([
                    'user_id' => $userId,
                    'session_id' => $sessionId,
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'variation_id' => $variantId,
                    'quantity' => $quantity,
                    'price' => $price,
                    'options' => $options,
                ]);
            }

            $enrichedCart = Cart::getEnrichedCart();

            return response()->json($enrichedCart);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function viewCart()
    {
        $cartItems = Cart::getEnrichedCart();
        return view('pages.cart', compact('cartItems'));
    }

    public function carts(Request $request)
    {
        $enrichedCart = Cart::getEnrichedCart();
        return response()->json($enrichedCart);
    }

    public function removeFromCart(Request $request)
    {
        try {
            $productId = $request->input('product_id');
            $variantId = $request->input('variant_id');
            $cartId = $request->input('cart_id');

            $userId = Auth::id();
            $sessionId = session()->getId();

            $query = Cart::query();
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId)->whereNull('user_id');
            }

            if ($cartId) {
                $query->where('id', $cartId);
            } elseif ($productId) {
                $query->where('product_id', $productId);
                if ($variantId) {
                    $query->where(function($q) use ($variantId) {
                        $q->where('variant_id', $variantId)
                          ->orWhere('variation_id', $variantId);
                    });
                }
            }

            $query->delete();

            $enrichedCart = Cart::getEnrichedCart();
            return response()->json($enrichedCart);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateCart(Request $request)
    {
        try {
            $productId = $request->input('product_id');
            $variantId = $request->input('variant_id');
            $quantity = (int) $request->input('quantity', 1);

            $userId = Auth::id();
            $sessionId = session()->getId();

            $query = Cart::query();
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId)->whereNull('user_id');
            }

            if ($productId) {
                $query->where('product_id', $productId);
            }
            if ($variantId) {
                $query->where(function($q) use ($variantId) {
                    $q->where('variant_id', $variantId)
                      ->orWhere('variation_id', $variantId);
                });
            }

            $cartItem = $query->first();

            if ($cartItem) {
                if ($quantity > 0) {
                    $cartItem->quantity = $quantity;
                    $cartItem->save();
                } else {
                    $cartItem->delete();
                }
            }

            $enrichedCart = Cart::getEnrichedCart();
            return response()->json($enrichedCart);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
