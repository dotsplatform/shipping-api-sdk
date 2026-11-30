<?php

/**
 * Description of FailShippingStubClientTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\Client;

use Dotsplatform\ShippingApiSdk\Client\FailShippingStubClient;
use Dotsplatform\ShippingApiSdk\Exceptions\ShippingApiException;
use PHPUnit\Framework\TestCase;

class FailShippingStubClientTest extends TestCase
{
    public function testGetAvailableCarriersThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->getAvailableCarriers();
    }

    public function testCancelOrderShipmentThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->cancelOrderShipment('order-id');
    }
}
