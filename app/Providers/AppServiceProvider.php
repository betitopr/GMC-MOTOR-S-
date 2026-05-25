<?php

namespace App\Providers;

use App\Filesystem\WindowsCompatibleFilesystem;
use App\Models\Product;
use App\Observers\ProductObserver;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->extend('files', function ($filesystem, $app) {
            if (PHP_OS_FAMILY !== 'Windows') {
                return $filesystem;
            }

            return new WindowsCompatibleFilesystem;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        app()->setLocale(config('app.locale', 'es'));

        Carbon::setLocale('es');
        Carbon::setToStringFormat('d/m/Y h:i A');
        date_default_timezone_set('America/Lima');

        Product::observe(ProductObserver::class);
    }
}
