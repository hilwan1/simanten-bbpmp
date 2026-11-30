<?php

namespace App\Providers;

use App\Models\Permintaan;
use App\Models\Barang;
use App\Models\Kendaraan;
use Illuminate\Support\ServiceProvider;
use App\Models\Kategori;
use Illuminate\Support\Facades\URL;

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
public function boot()
{
    view()->composer('*', function ($view) {
        $view->with('countPermintaan', Permintaan::where('status', 'diproses')->count());
        $view->with('countSelesai', 
    Permintaan::whereIn('status', ['diterima', 'diinput', 'ditolak'])->count()
);
        $view->with('countBarang', Barang::count());
        $view->with('countKendaraan', Kendaraan::count());
        $view->with('kategori', Kategori::all());
    });

    if (config('app.env') !== 'local' || env('FORCE_HTTPS')) {
            URL::forceScheme('https');
        }
}
}
