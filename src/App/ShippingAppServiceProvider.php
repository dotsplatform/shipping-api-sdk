<?php

/**
 * Description of ShippingAppServiceProvider.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk;

use Dotsplatform\ShippingApiSdk\Client\ShippingClient;
use Dotsplatform\ShippingApiSdk\Client\ShippingHttpClient;
use Illuminate\Support\ServiceProvider;

class ShippingAppServiceProvider extends ServiceProvider
{
    public array $bindings = [
        ShippingClient::class => ShippingHttpClient::class,
    ];

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/shipping-api-sdk.php', 'shipping-api-sdk');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/shipping-api-sdk.php' => config_path('shipping-api-sdk.php'),
        ], 'config');
    }
}
