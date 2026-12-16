<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Pro tento projekt nejsou potřeba vlastní služby.
    }

    public function boot(): void
    {
        // Aplikace využívá výchozí nastavení Laravelu.
    }
}
