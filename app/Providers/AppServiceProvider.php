<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Our templates use Bootstrap 5, so render pagination links with Bootstrap classes.
        Paginator::useBootstrapFive();
    }
}
