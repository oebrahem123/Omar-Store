<?php

namespace App\Providers;
use App\Models\Order;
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
          view()->composer('*', function ($view) {
        if (auth()->check()) {
            $order = Order::where('user_id', auth()->id())
                          ->latest()
                          ->first();
        } else {
            $order = null;
        }

        $view->with('order', $order);
    });
    }
}
