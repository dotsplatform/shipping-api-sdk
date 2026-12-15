<?php

/**
 * Description of FailShippingStubClientTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\Client;

use Dotsplatform\ShippingApiSdk\Client\FailShippingStubClient;
use Dotsplatform\ShippingApiSdk\DTO\Params\UpdateOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\Exceptions\ShippingApiException;
use PHPUnit\Framework\TestCase;

class FailShippingStubClientTest extends TestCase
{
    public function testGetAvailableCarriersThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->getAvailableCarriers();
    }

    public function testCheckCompanyIntegrationThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->checkCompanyIntegration('company-id', 'nova_poshta');
    }

    public function testCancelOrderShipmentThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->cancelOrderShipment('order-id');
    }

    public function testUpdateOrderShipmentThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->updateOrderShipment('order-id', UpdateOrderShipmentParams::fromArray([]));
    }

    public function testDeleteOrderShipmentThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->deleteOrderShipment('order-id');
    }

    public function testRefreshOrderShipmentThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->refreshOrderShipment('order-id');
    }

    public function testDownloadOrderShipmentDocumentThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->downloadOrderShipmentDocument('order-id', 'waybill_a4');
    }

    public function testCreateShipmentRegisterThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->createShipmentRegister('company-id', 'nova_poshta', ['shipment-id']);
    }

    public function testDeleteShipmentRegisterThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->deleteShipmentRegister('register-id');
    }

    public function testDownloadShipmentRegisterThrowsApiException(): void
    {
        $this->expectException(ShippingApiException::class);

        (new FailShippingStubClient())->downloadShipmentRegister('register-id');
    }
}
