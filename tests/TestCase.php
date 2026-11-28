<?php

/**
 * Description of TestCase.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests;

use Dotsplatform\ShippingApiSdk\ShippingAppServiceProvider;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Orchestra\Testbench\TestCase as LaravelTestCase;
use Tests\Doubles\MockedShippingHttpClient;

abstract class TestCase extends LaravelTestCase
{
    protected const string TEST_HOST = 'https://shipping.test';

    protected const string TEST_GATEWAY_TOKEN = 'test-internal-gateway-token';

    protected function getPackageProviders($app): array
    {
        return [
            ShippingAppServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('shipping-api-sdk.shipping-server.host', self::TEST_HOST);
        $app['config']->set('shipping-api-sdk.shipping-server.token', self::TEST_GATEWAY_TOKEN);
    }

    protected function makeMockedClient(Response ...$responses): MockedShippingHttpClient
    {
        return new MockedShippingHttpClient(new MockHandler($responses));
    }

    protected function makeJsonResponse(int $httpStatus, array $body): Response
    {
        return new Response($httpStatus, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR));
    }
}
