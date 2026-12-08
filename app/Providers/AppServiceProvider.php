<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->isProduction()) {
            URL::forceScheme('https');

            if (! $this->app->runningInConsole()) {
                try {
                    if (! Schema::hasTable('users')) {
                        Artisan::call('migrate', ['--force' => true]);
                    }
                    if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD') && ! User::where('role', 'admin')->exists()) {
                        Artisan::call('db:seed', ['--force' => true]);
                    }
                } catch (\Throwable $e) {
                    // Ignore during bootstrap if DB is temporarily unavailable
                }
            }
        }
    }
}
