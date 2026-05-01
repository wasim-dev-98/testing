<?php

namespace Modules\User\Providers;

use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
   public function boot(): void
{
    $this->loadRoutesFrom(base_path('Modules/User/Routes/api.php'));
    
    $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'User');
}
}
