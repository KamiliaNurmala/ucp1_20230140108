<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * Dijalankan saat aplikasi pertama kali dimuat
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     * Dijalankan setelah semua service provider terdaftar
     */
    public function boot(): void
    {
        // Gate untuk mengelola Product
        // Hanya user dengan role 'admin' yang bisa mengakses
        Gate::define('manage-product', function ($user) {
            // Mengembalikan true jika role user adalah 'admin'
            return $user->role === 'admin';
        });

        // Gate untuk mengelola Category
        // Hanya user dengan role 'admin' yang bisa mengakses
        Gate::define('manage-category', function ($user) {
            // Mengembalikan true jika role user adalah 'admin'
            return $user->role === 'admin';
        });
    }
}