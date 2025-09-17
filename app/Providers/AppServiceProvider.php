<?php

namespace App\Providers;

use App\Models\Laboratory;
use App\Models\ProductionType;
use App\Models\TeamType;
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
        View::composer('layouts.includes.header', function ($view) {
            $view->with('laboratories', Laboratory::orderBy('name')->get());
            $view->with('productionTypes', ProductionType::all());
            $view->with('teamTypes', TeamType::all());
        });
    }
}
