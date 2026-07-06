<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // 👈 1. WAJIB IMPORT INI CUG!
use App\Models\User;                 // 👈 2. WAJIB IMPORT INI JUGA!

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
        // 👑 KUNCI SUPAYA VARIABEL INI BISA DIAKSES DI BLADE MANAPUN TANPA LEWAT CONTROLLER
        View::share('totalDataPetugas', User::count());
    }
}
