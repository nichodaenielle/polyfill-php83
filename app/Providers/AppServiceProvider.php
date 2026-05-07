<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            if (auth()->check()) {
                $view->with('currentTenant', auth()->user()->tenant);
            }
        });

        \Illuminate\Support\Facades\View::composer(
            ['layouts.app', 'layouts.superadmin'],
            \App\Http\View\Composers\NotificationComposer::class
        );
    }
}
