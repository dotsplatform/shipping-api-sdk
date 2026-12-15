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
use Dotsplatform\ShippingApiSdk\DTO\Params\UpdateOrderShipmentParams;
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

    public function testUpdateOrderShipmentExpectsCreatedShipmentWithoutRecreation(): void
    {
        $result = (new SuccessShippingStubClient())->updateOrderShipment(
            'order-id',
            UpdateOrderShipmentParams::fromArray(['declaredValue' => 900.0]),
        );

        $this->assertFalse($result->isRecreationQueued());
        $this->assertSame('created', $result->getShipment()->getStatus());
        $this->assertSame('order-id', $result->getShipment()->getOrderId());
        $this->assertTrue($result->getShipment()->isOperationAllowed('update'));
    }

    public function testDeleteOrderShipmentExpectsDeletedShipment(): void
    {
        $shipment = (new SuccessShippingStubClient())->deleteOrderShipment('order-id');

        $this->assertSame('deleted', $shipment->getStatus());
        $this->assertSame(['create'], $shipment->getAllowedOperations());
    }

    public function testRefreshOrderShipmentExpectsCreatedShipment(): void
    {
        $shipment = (new SuccessShippingStubClient())->refreshOrderShipment('order-id');

        $this->assertSame('created', $shipment?->getStatus());
        $this->assertSame('20450000000000', $shipment?->getTrackingNumber());
    }

    public function testDownloadOrderShipmentDocumentExpectsPdfFile(): void
    {
        $document = (new SuccessShippingStubClient())->downloadOrderShipmentDocument('order-id', 'marking_85x85');

        $this->assertSame('application/pdf', $document->getContentType());
        $this->assertSame('ttn-20450000000000-marking_85x85.pdf', $document->getFileName());
        $this->assertNotSame('', $document->getContents());
    }

    public function testCheckCompanyIntegrationExpectsOkItems(): void
    {
        $items = (new SuccessShippingStubClient())->checkCompanyIntegration('company-id', 'nova_poshta')->getItems();

        $this->assertNotEmpty($items);
        foreach ($items as $item) {
            $this->assertSame('ok', $item->getStatus());
        }
    }

    public function testFindCarrierCompanyIdsExpectsEmptyList(): void
    {
        $this->assertSame([], (new SuccessShippingStubClient())->findCarrierCompanyIds('account-id', 'nova_poshta'));
    }

    public function testFindCompanyRegistersExpectsEmptyList(): void
    {
        $this->assertSame([], (new SuccessShippingStubClient())->findCompanyRegisters('company-id', 'nova_poshta'));
    }

    public function testFindRegistrableShipmentsExpectsEmptyList(): void
    {
        $this->assertSame([], (new SuccessShippingStubClient())->findRegistrableShipments('company-id', 'nova_poshta'));
    }

    public function testCreateShipmentRegisterExpectsRegisterWithGivenShipments(): void
    {
        $register = (new SuccessShippingStubClient())->createShipmentRegister(
            'company-id',
            'nova_poshta',
            ['shipment-1', 'shipment-2'],
        );

        $this->assertSame('019a0000-0000-7000-8000-000000000002', $register->getId());
        $this->assertSame('company-id', $register->getCompanyId());
        $this->assertSame('105-00000001', $register->getNumber());
        $this->assertCount(2, $register->getShipments());
        $this->assertSame('shipment-2', $register->getShipments()[1]->getId());
    }

    public function testFindShipmentRegisterExpectsNull(): void
    {
        $this->assertNull((new SuccessShippingStubClient())->findShipmentRegister('register-id'));
    }

    public function testAddShipmentsToRegisterExpectsGivenShipments(): void
    {
        $register = (new SuccessShippingStubClient())->addShipmentsToRegister('register-id', ['shipment-1']);

        $this->assertSame('register-id', $register->getId());
        $this->assertCount(1, $register->getShipments());
    }

    public function testRemoveShipmentsFromRegisterExpectsNoShipments(): void
    {
        $register = (new SuccessShippingStubClient())->removeShipmentsFromRegister('register-id', ['shipment-1']);

        $this->assertSame('register-id', $register->getId());
        $this->assertSame([], $register->getShipments());
    }

    public function testDownloadShipmentRegisterExpectsPdfFile(): void
    {
        $document = (new SuccessShippingStubClient())->downloadShipmentRegister('register-id');

        $this->assertSame('application/pdf', $document->getContentType());
        $this->assertSame('register-105-00000001.pdf', $document->getFileName());
    }
}
