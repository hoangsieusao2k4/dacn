<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
         View::composer('*', function ($view) {
        $navCategories = Category::with('children.children')
            ->whereIn('slug', ['nam', 'nu', 'phu-kien'])
            ->get();

        $view->with('navCategories', $navCategories);
    });
        //

    }
}
