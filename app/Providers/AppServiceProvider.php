<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;   // thêm dòng này
use App\Models\Cart;
use App\Models\Brand;
use App\Models\Category; 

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

    
    public function boot()
    {
        View::composer('*', function ($view) {
            $view->with('categories', Category::all());
        });

        View::composer('*', function ($view) {
            $view->with('brands', Brand::all());
        });
        View::composer('*', function ($view) {
            $cart = null;
            if (Auth::check()) {
                $cart = Cart::where('user_id', Auth::id())
                            ->with('items.product')
                            ->first();
            }
            $view->with('cart', $cart);
        });
    }


}
