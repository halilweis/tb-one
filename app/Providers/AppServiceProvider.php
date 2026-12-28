<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Organization\Services\OrganizationContext;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(
            OrganizationContext::class,
            OrganizationContext::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
