<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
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
        View::composer('layouts.app', function ($view) {
            $cartCount = 0;
            $cartTotal = 0;

            if (Auth::check() && Auth::user()->isMahasiswa()) {
                $cartItems = Auth::user()->carts()->with('product:id,price')->get();
                $cartCount = (int) $cartItems->sum('quantity');
                $cartTotal = (int) round($cartItems->sum(
                    fn ($item) => $item->quantity * (float) ($item->product?->price ?? 0)
                ));
            }

            $view->with([
                'cartCount' => $cartCount,
                'cartTotal' => $cartTotal,
            ]);
        });
    }
}
