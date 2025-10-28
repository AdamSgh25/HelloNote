<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\{ForgetPasswordService,EmailService};

class ForgetPasswordProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(ForgetPasswordService::class,function ($app){
            return new ForgetPasswordService();
        });
        $this->app->singleton(EmailService::class,function ($app){
            return new EmailService($app->make(ForgetPasswordService::class));
        });        
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
