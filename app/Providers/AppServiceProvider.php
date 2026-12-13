<?php

namespace App\Providers;

use App\Services\Payments\FakeGateway;
use App\Services\Payments\PaymentGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // register sercice 
        // RIGHT
        $this->app->bind(
            PaymentGateway::class,
            fn() => match (config('services.payment.driver', 'fake')) {
                // 'bakong' => new \App\Services\Payments\BakongGateway(),
                default  => new FakeGateway(),
            }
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
