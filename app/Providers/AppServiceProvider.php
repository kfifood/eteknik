<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ToolLoan;
use App\Models\ToolLoanItem;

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
        ToolLoanItem::observe(\App\Observers\ToolLoanItemObserver::class);
    }
}
