<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Keeps indexed text columns within the limits of shared-hosting MySQL.
        Schema::defaultStringLength(191);
    }
}
