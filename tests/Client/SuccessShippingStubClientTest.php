<?php

/**
 * Description of SuccessShippingStubClientTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\Client;

use Dotsplatform\ShippingApiSdk\Client\SuccessShippingStubClient;
use Dotsplatform\ShippingApiSdk\DTO\Params\StoreCompanyCarrierSettingsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\UpsertOrderShipmentParams;
use PHPUnit\Framework\TestCase;

class SuccessShippingStubClientTest extends TestCase
{
    public function testUpsertOrderShipmentExpectsCreatedShipmentWithTrackingNumber(): void
    {
        $shipment = (new SuccessShippingStubClient())->upsertOrderShipment('order-id', UpsertOrderShipmentParams::fromArray([
            'accountId' => 'account-id',
            'companyId' => 'company-id',
            'companyAddressId' => 'company-address-id',
            'orderNumber' => '12345',
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'destination' => [
                'settlement' => ['id' => 'settlement-ref'],
                'pickupPoint' => ['id' => 'warehouse-ref'],
            ],
            'recipient' => [
                'lastName' => 'Шевченко',
                'firstName' => 'Тарас',
                'phone' => '380631234567',
            ],
            'declaredValue' => 1250.0,
        ]));

        $this->assertSame('order-id', $shipment->getOrderId());
        $this->assertSame('created', $shipment->getStatus());
        $this->assertSame('20450000000000', $shipment->getTrackingNumber());
    }

    public function testStoreCompanyCarrierSettingsExpectsStoredValuesEchoed(): void
    {
        $settings = (new SuccessShippingStubClient())->storeCompanyCarrierSettings(
            'company-id',
            'nova_poshta',
            StoreCompanyCarrierSettingsParams::fromArray([
                'accountId' => 'account-id',
                'enabled' => true,
                'apiKey' => 'new-key',
                'payerType' => 'sender',
            ]),
        );

        $this->assertTrue($settings->isEnabled());
        $this->assertTrue($settings->hasCredentials());
        $this->assertSame('sender', $settings->getPayerType());
        $this->assertNull($settings->getParcel());
    }

    public function testFindOrderShipmentExpectsNull(): void
    {
        $this->assertNull((new SuccessShippingStubClient())->findOrderShipment('order-id'));
    }

    public function testCancelOrderShipmentExpectsCancelledShipment(): void
    {
        $shipment = (new SuccessShippingStubClient())->cancelOrderShipment('order-id');

        $this->assertSame('cancelled', $shipment?->getStatus());
        $this->assertSame('order-id', $shipment?->getOrderId());
    }
}
