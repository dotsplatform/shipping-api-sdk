<?php

/**
 * Description of ShippingAppServiceProviderTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests;

use Dotsplatform\ShippingApiSdk\Client\ShippingClient;
use Dotsplatform\ShippingApiSdk\Client\ShippingHttpClient;

class ShippingAppServiceProviderTest extends TestCase
{
    public function testRegisterExpectsHttpClientBoundToInterface(): void
    {
        $this->assertInstanceOf(ShippingHttpClient::class, app(ShippingClient::class));
    }
}
