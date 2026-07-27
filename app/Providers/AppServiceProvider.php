<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Media;
use App\Models\Category;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use View;

class AppServiceProvider extends ServiceProvider
{
    private $cartItems = [];
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        App::singleton('cartItems', function () {
            return $this->cartItems;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        View::composer('*', function($view)
        {
            $loggedInUser = Auth::user();
            $view->with('loggedInUser', $loggedInUser);

            $media = Media::orderBy('created_at', 'desc')->get();
            $view->with('media', $media);

            $rawCart = Cookie::get('cartItems') ? json_decode(Cookie::get('cartItems'), true) : [];
            $enrichedCart = [];

            if (is_array($rawCart)) {
                foreach ($rawCart as $key => $item) {
                    if (is_array($item)) {
                        $productId = $item['product_id'] ?? $key;
                        $variantId = $item['variant_id'] ?? null;
                        
                        $product = \App\Models\Product::find($productId);
                        $variant = $variantId ? \App\Models\Variant::find($variantId) : ($product ? $product->variants()->first() : null);
                        
                        if ($product) {
                            $enrichedCart[$key] = [
                                'product_id' => $productId,
                                'variant_id' => $variantId,
                                'product' => $product,
                                'variant' => $variant,
                                'quantity' => $item['quantity'] ?? 1,
                            ];
                        }
                    }
                }
            }

            $this->cartItems = $enrichedCart;
            $view->with('cartItems', $this->cartItems);
        });
    }
}
