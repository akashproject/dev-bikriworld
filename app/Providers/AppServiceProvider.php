<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Media;
use App\Models\Category;
use App\Models\Cart;
use Illuminate\Support\Facades\App;
use View;

class AppServiceProvider extends ServiceProvider
{
    private $cartItems = [];
    /**
     * Register any application services.
     */
    public function register(): void
    {
        App::singleton('cartItems', function () {
            return $this->cartItems;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function($view)
        {
            try {
                $loggedInUser = Auth::user();
                $view->with('loggedInUser', $loggedInUser);

                $media = Media::orderBy('created_at', 'desc')->get();
                $view->with('media', $media);

                $this->cartItems = Cart::getEnrichedCart();
                $view->with('cartItems', $this->cartItems);
            } catch (\Throwable $e) {
                // Fallback gracefully if database is unreachable or during CLI/mail render
                $view->with('loggedInUser', null);
                $view->with('media', collect());
                $view->with('cartItems', []);
            }
        });
    }
}
