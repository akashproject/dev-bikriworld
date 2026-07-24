<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Variant;

class ProductController extends Controller
{
    /**
     * Show the product details page with its variations.
     */
    public function show($slug)
    {
        $contentMain = Product::with(['variants' => function ($query) {
            $query->where('status', '1');
        }])->where('slug', $slug)->firstOrFail();
        // Extract all options
        $options = [];
        foreach ($contentMain->variants as $variant) {
            if ($variant->attributes) {
                foreach ($variant->attributes as $key => $value) {
                    $options[$key][] = $value;
                }
            }
        }

        foreach ($options as $key => $values) {
            $options[$key] = array_values(array_unique($values));
        }

        $defaultVariant = null;
        if ($contentMain->variants && $contentMain->variants->count() > 0) {
            $defaultAttributes = [];
            foreach ($options as $key => $values) {
                if (!empty($values)) {
                    $defaultAttributes[$key] = $values[0];
                }
            }
            foreach ($contentMain->variants as $variant) {
                $match = true;
                if ($variant->attributes) {
                    foreach ($defaultAttributes as $k => $v) {
                        if (!isset($variant->attributes[$k]) || $variant->attributes[$k] !== $v) {
                            $match = false;
                            break;
                        }
                    }
                } else {
                    $match = false;
                }
                if ($match) {
                    $defaultVariant = $variant;
                    break;
                }
            }
            if (!$defaultVariant) {
                $defaultVariant = $contentMain->variants->first();
            }
        }

        return view('product.show', compact('contentMain', 'options', 'defaultVariant'));
    }

    public function getVariant(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variation' => 'required|array'
        ]);

        try {
            $productId = $request->input('product_id');
            $requestedVariation = $request->input('variation'); // e.g., ['Color' => 'Blue', 'Storage' => '128GB']

            $product = Product::with(['variants' => function ($query) {
                $query->where('status', '1');
            }])->findOrFail($productId);

            $matchedVariant = null;
            foreach ($product->variants as $variant) {
                $match = true;
                if ($variant->attributes) {
                    foreach ($requestedVariation as $k => $v) {
                        if (!isset($variant->attributes[$k]) || $variant->attributes[$k] !== $v) {
                            $match = false;
                            break;
                        }
                    }
                } else {
                    $match = false;
                }
                if ($match) {
                    $matchedVariant = $variant;
                    break;
                }
            }

            if ($matchedVariant) {
                return response()->json([
                    'success' => true,
                    'variant' => [
                        'id' => $matchedVariant->id,
                        'price' => $matchedVariant->price,
                        'sale_price' => $matchedVariant->sale_price,
                        'formatted_price' => number_format($matchedVariant->price, 2),
                        'formatted_sale_price' => number_format($matchedVariant->sale_price, 2),
                        'sku' => $matchedVariant->sku,
                        'stock' => $matchedVariant->stock,
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Variant not found.',
            ], 444);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving variant details.',
            ], 422);
        }
    }
    /**
     * Add a product variant to the session-based cart.
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = Variant::with('product')->findOrFail($request->variant_id);

        if ($variant->status !== '1') {
            return response()->json([
                'success' => false,
                'message' => 'This variant is currently unavailable.'
            ], 422);
        }

        if ($variant->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Requested quantity exceeds available stock (' . $variant->stock . ' left).'
            ], 422);
        }

        $cart = session()->get('cart', []);

        // If variant already in cart, update quantity
        if (isset($cart[$variant->id])) {
            $newQuantity = $cart[$variant->id]['quantity'] + $request->quantity;
            if ($newQuantity > $variant->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Total requested quantity exceeds available stock (' . $variant->stock . ' left).'
                ], 422);
            }
            $cart[$variant->id]['quantity'] = $newQuantity;
        } else {
            $cart[$variant->id] = [
                'id' => $variant->id,
                'sku' => $variant->sku,
                'attributes' => $variant->attributes,
                'price' => $variant->price,
                'sale_price' => $variant->sale_price,
                'stock' => $variant->stock,
                'featured_image' => $variant->featured_image ?? $variant->product->featured_image,
                'product_title' => $variant->product->title,
                'product_slug' => $variant->product->slug,
                'quantity' => (int) $request->quantity,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully!',
            'cart_count' => array_sum(array_column($cart, 'quantity')),
        ]);
    }

    /**
     * View the shopping cart page.
     */
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    /**
     * Remove an item from the cart.
     */
    public function removeFromCart(Request $request)
    {
        $request->validate([
            'variant_id' => 'required',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->variant_id])) {
            unset($cart[$request->variant_id]);
            session()->put('cart', $cart);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart.',
                'cart_count' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->back()->with('message', 'Item removed from cart.');
    }

    /**
     * Update the quantity of an item in the cart.
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = Variant::findOrFail($request->variant_id);
        
        if ($variant->stock < $request->quantity) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only ' . $variant->stock . ' items in stock.'
                ], 422);
            }
            return redirect()->back()->withErrors(['quantity' => 'Only ' . $variant->stock . ' items in stock.']);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$request->variant_id])) {
            $cart[$request->variant_id]['quantity'] = (int) $request->quantity;
            session()->put('cart', $cart);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cart updated.',
                'cart_count' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->back()->with('message', 'Cart updated successfully.');
    }
}
