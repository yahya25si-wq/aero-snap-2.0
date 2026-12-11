<?php

namespace App\Providers;

use App\Payments\PaymentGateway;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Gateway pembayaran dipilih lewat PAYMENT_DRIVER (default: demo).
        $this->app->bind(PaymentGateway::class, function () {
            $class = config('payment.gateways.'.config('payment.driver')) ?? config('payment.gateways.demo');

            return new $class;
        });
    }

    public function boot(): void
    {
        // Seluruh antarmuka berbahasa Indonesia (bisa diganti lewat AEROSNAP_LOCALE).
        App::setLocale(config('aerosnap.locale', 'id'));
    }
}
