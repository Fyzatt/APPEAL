<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Observers\ModelActivityObserver;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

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
        // Register model observers for automatic activity logging
        $observer = ModelActivityObserver::class;
        User::observe($observer);
        Kategori::observe($observer);
        Alat::observe($observer);
        Peminjaman::observe($observer);
        Pengembalian::observe($observer);
    }
}
