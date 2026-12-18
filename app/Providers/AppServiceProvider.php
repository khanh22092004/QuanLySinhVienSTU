<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;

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
        // Quy tắc dùng chung: chỉ cho phép chữ cái và khoảng trắng
        Validator::extend('chi_nhap_chu', function ($attribute, $value, $parameters, $validator) {
            return preg_match('/^[\p{L}\s]+$/u', $value);
        },   );
    }
}
