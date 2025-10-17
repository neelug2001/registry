<?php

namespace App\Providers;
    use App\Models\User;
use App\Observers\ModelAuditObserver;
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


public function boot()
{
    User::observe(ModelAuditObserver::class);
}

}
