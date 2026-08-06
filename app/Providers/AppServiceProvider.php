<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Produit;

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
         view()->share('alertes',
        Produit::whereColumn('stock', '<=', 'stock_minimum')->get()
    );
    }
}
