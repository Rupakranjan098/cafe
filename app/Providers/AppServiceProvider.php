<?php

namespace App\Providers;

use App\Models\CafeSetting;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Security API Rate Limiters
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('checkout', function (Request $request) {
            return Limit::perMinute(6)->by($request->user()?->id ?: $request->ip());
        });

        View::composer('*', function ($view) {
            static $settings = null;
            static $categories = null;

            if ($settings === null) {
                try {
                    $settings = CafeSetting::all()->pluck('value', 'key')->toArray();
                } catch (\Throwable $e) {
                    $settings = [];
                }
            }

            if ($categories === null) {
                try {
                    $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
                } catch (\Throwable $e) {
                    $categories = collect();
                }
            }

            $cartCount = 0;
            try {
                if (Auth::check()) {
                    $cart = Cart::where('user_id', Auth::id())->with('items')->first();
                    $cartCount = $cart ? $cart->items->sum('quantity') : 0;
                } else {
                    $sessionId = session()->get('cart_session_id');
                    if ($sessionId) {
                        $cart = Cart::where('session_id', $sessionId)->with('items')->first();
                        $cartCount = $cart ? $cart->items->sum('quantity') : 0;
                    }
                }
            } catch (\Throwable $e) {
                $cartCount = 0;
            }

            $wishlistCount = 0;
            try {
                if (Auth::check()) {
                    $wishlistCount = Wishlist::where('user_id', Auth::id())->count();
                }
            } catch (\Throwable $e) {
                $wishlistCount = 0;
            }

            $view->with([
                'globalSettings' => $settings,
                'globalCategories' => $categories,
                'globalCartCount' => $cartCount,
                'globalWishlistCount' => $wishlistCount,
            ]);
        });
    }
}
