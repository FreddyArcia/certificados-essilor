<?php

namespace App\Providers;

use App\Models\ColombianDepartment;
use App\Models\EssilorProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Schema::defaultStringLength(191);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        view()->composer('home.index', function ($view) {
            $view->with('departments', ColombianDepartment::all());
        });
        view()->composer('dashboard.*', function ($view) {
            $view->with('user', Auth::user());
            $view->with('userLogged', Auth::check());
        });
        view()->composer(['dashboard.products.list','dashboard.certificates.new','dashboard.certificates.load','dashboard.reports'], function ($view) {
            $view->with('products', EssilorProduct::all());
        });
    }
}
