<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Variation;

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

    public function listByCategory(Request $request, $slug)
    {   
        $category = Category::where('slug', $slug)->first();
        
        // 1. Base query for active products in this category
        $productsQuery = Product::where('status', '1');
        if ($category && $category->id) {
            $productsQuery = $productsQuery->whereHas('item', function ($query) use ($category) {
                $query->where('category_id', $category->id);
            });
        }

        // 2. Fetch unfiltered products to determine all available attributes and variations for this category
        $unfilteredProducts = (clone $productsQuery)->with(['variants' => function ($query) {
            $query->where('status', '1');
        }])->get();
        $availableOptions = [];
        foreach ($unfilteredProducts as $product) {
            foreach ($product->variants as $variant) {
                if ($variant->attributes) {
                    foreach ($variant->attributes as $attrName => $varName) {
                        $availableOptions[$attrName][] = $varName;
                    }
                }
            }
        }
        foreach ($availableOptions as $attrName => $values) {
            $availableOptions[$attrName] = array_values(array_unique($values));
        }

        // Calculate in-stock and out-of-stock counts for this category
        $stockCounts = [
            'in_stock' => 0,
            'out_of_stock' => 0,
        ];
        foreach ($unfilteredProducts as $product) {
            if ($product->isOutOfStock()) {
                $stockCounts['out_of_stock']++;
            } else {
                $stockCounts['in_stock']++;
            }
        }

        // 3. Filter by selected brands if checked
        if ($request->filled('brands')) {
            $brandSlugs = $request->input('brands');
            if (is_array($brandSlugs)) {
                $productsQuery = $productsQuery->whereHas('item.brand', function ($query) use ($brandSlugs) {
                    $query->whereIn('slug', $brandSlugs);
                });
            }
        }

        // 4. Filter by attributes dynamically
        foreach ($availableOptions as $attrName => $values) {
            $inputKey = str_replace(' ', '_', $attrName);
            $variationIds = $request->input($attrName) ?? $request->input($inputKey);
            if ($variationIds && is_array($variationIds)) {
                $variationNames = Variation::whereIn('id', $variationIds)->pluck('name')->toArray();
                if (!empty($variationNames)) {
                    $productsQuery = $productsQuery->whereHas('variants', function ($query) use ($attrName, $variationNames) {
                        $query->where('status', '1')
                              ->where(function($q) use ($attrName, $variationNames) {
                                  foreach ($variationNames as $name) {
                                      $q->orWhere('attributes->' . $attrName, $name);
                                  }
                              });
                    });
                }
            }
        }

        // 5. Filter by stock status (In Stock / Out of Stock)
        $stockInput = $request->input('stock_status') ?? $request->input('stock');
        if (!empty($stockInput)) {
            $stockStatuses = is_array($stockInput) ? $stockInput : [$stockInput];
            $hasInStock = false;
            $hasOutOfStock = false;

            foreach ($stockStatuses as $status) {
                $cleanStatus = strtolower(str_replace(['_', '-'], '', (string) $status));
                if ($cleanStatus === 'instock') {
                    $hasInStock = true;
                } elseif ($cleanStatus === 'outofstock' || $cleanStatus === 'outstock') {
                    $hasOutOfStock = true;
                }
            }

            if ($hasInStock && !$hasOutOfStock) {
                // Products with at least one active variant that has stock > 0
                $productsQuery = $productsQuery->whereHas('variants', function ($query) {
                    $query->where('status', '1')->where('stock', '>', 0);
                });
            } elseif ($hasOutOfStock && !$hasInStock) {
                // Products with NO active variant that has stock > 0
                $productsQuery = $productsQuery->whereDoesntHave('variants', function ($query) {
                    $query->where('status', '1')->where('stock', '>', 0);
                });
            }
        }

        // 6. Paginate final filtered results with eager loaded relationships
        $products = $productsQuery->with([
            'item.brand',
            'variants' => function ($query) {
                $query->where('status', '1');
            }
        ])->paginate(16)->withQueryString();

        // Calculate out-of-stock flag (true if every variation has stock <= 0 or no active variations exist)
        $products->getCollection()->transform(function ($product) {
            $product->is_out_of_stock = $product->isOutOfStock();
            return $product;
        });

        if ($request->ajax() || $request->wantsJson() || $request->has('ajax')) {
            return response()->json([
                'success' => true,
                'html' => view('product._items', compact('products'))->render(),
                'hasMorePages' => $products->hasMorePages(),
                'nextPageUrl' => $products->nextPageUrl(),
                'currentPage' => $products->currentPage(),
                'total' => $products->total(),
            ]);
        }

        return view('product.list', compact('products', 'category', 'availableOptions', 'stockCounts'));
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
     * Add a product variant to the DB cart.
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

        $userId = Auth::id();
        $sessionId = session()->getId();

        $cartItem = Cart::where('product_id', $variant->product_id)
            ->where(function($q) use ($variant) {
                $q->where('variant_id', $variant->id)->orWhere('variation_id', $variant->id);
            })
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->where('session_id', $sessionId)->whereNull('user_id'))
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($newQuantity > $variant->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Total requested quantity exceeds available stock (' . $variant->stock . ' left).'
                ], 422);
            }
            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'product_id' => $variant->product_id,
                'variant_id' => $variant->id,
                'variation_id' => $variant->id,
                'quantity' => (int) $request->quantity,
                'price' => $variant->sale_price ?? $variant->price,
            ]);
        }

        $enrichedCart = Cart::getEnrichedCart();

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully!',
            'cart_count' => count($enrichedCart),
        ]);
    }

    /**
     * View the shopping cart page.
     */
    public function viewCart()
    {
        $cartItems = Cart::getEnrichedCart();
        return view('pages.cart', compact('cartItems'));
    }

    /**
     * Remove an item from the cart.
     */
    public function removeFromCart(Request $request)
    {
        $request->validate([
            'variant_id' => 'required',
        ]);

        $userId = Auth::id();
        $sessionId = session()->getId();

        Cart::where(function($q) use ($request) {
                $q->where('variant_id', $request->variant_id)
                  ->orWhere('variation_id', $request->variant_id)
                  ->orWhere('product_id', $request->variant_id);
            })
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->where('session_id', $sessionId)->whereNull('user_id'))
            ->delete();

        $enrichedCart = Cart::getEnrichedCart();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart.',
                'cart_count' => count($enrichedCart),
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

        $userId = Auth::id();
        $sessionId = session()->getId();

        $cartItem = Cart::where(function($q) use ($request) {
                $q->where('variant_id', $request->variant_id)
                  ->orWhere('variation_id', $request->variant_id);
            })
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->where('session_id', $sessionId)->whereNull('user_id'))
            ->first();

        if ($cartItem) {
            $cartItem->quantity = (int) $request->quantity;
            $cartItem->save();
        }

        $enrichedCart = Cart::getEnrichedCart();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cart updated.',
                'cart_count' => count($enrichedCart),
            ]);
        }

        return redirect()->back()->with('message', 'Cart updated successfully.');
    }
}
