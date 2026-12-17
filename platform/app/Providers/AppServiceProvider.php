<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        // CRM: chei scurte pentru subiectele polimorfice (activități, sarcini, atașamente).
        \Illuminate\Database\Eloquent\Relations\Relation::morphMap(\App\Models\Crm\Concerns::SUBJECTS);
    }
}
