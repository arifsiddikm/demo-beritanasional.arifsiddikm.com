<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Fix setLocale error & Indonesian date format
        Carbon::setLocale('id');

        // Use Tailwind pagination
        Paginator::useTailwind();
    }
}
