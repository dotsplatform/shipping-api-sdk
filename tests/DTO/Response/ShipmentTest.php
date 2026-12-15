<?php

/**
 * Description of ShipmentTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\DTO\Response;

use Dotsplatform\ShippingApiSdk\DTO\Response\Shipment;
use PHPUnit\Framework\TestCase;

class ShipmentTest extends TestCase
{
    public function testFromArrayExpectsPrintRecreateAndRegisterFieldsRoundTrip(): void
    {
        $shipment = Shipment::fromArray([
            'id' => 'shipment-id',
            'orderId' => 'order-id',
            'status' => 'created',
            'allowedOperations' => ['refresh', 'print', 'remove_from_register'],
            'editUnavailableReason' => 'in_register',
            'shipmentRegisterId' => 'register-id',
            'shipmentRegisterNumber' => '105-83106340',
            'printedAt' => '2026-12-11T14:40:00+00:00',
            'recreatedAt' => '2026-12-11T11:53:20+00:00',
        ]);

        $restoredShipment = Shipment::fromArray($shipment->toArray());

        $this->assertSame('105-83106340', $restoredShipment->getShipmentRegisterNumber());
        $this->assertSame('2026-12-11T14:40:00+00:00', $restoredShipment->getPrintedAt());
        $this->assertSame('2026-12-11T11:53:20+00:00', $restoredShipment->getRecreatedAt());
        $this->assertSame('in_register', $restoredShipment->getEditUnavailableReason());
        $this->assertTrue($restoredShipment->isOperationAllowed('remove_from_register'));
        $this->assertTrue($restoredShipment->isPrinted());
        $this->assertTrue($restoredShipment->isInRegister());
    }

    public function testFromArrayExpectsNullsWhenServiceOmitsNewFields(): void
    {
        $shipment = Shipment::fromArray(['id' => 'shipment-id', 'orderId' => 'order-id', 'status' => 'created']);

        $this->assertNull($shipment->getShipmentRegisterNumber());
        $this->assertNull($shipment->getPrintedAt());
        $this->assertNull($shipment->getRecreatedAt());
        $this->assertFalse($shipment->isPrinted());
        $this->assertFalse($shipment->isInRegister());
    }

    public function testFromArrayExpectsLastErrorReason(): void
    {
        $shipment = Shipment::fromArray([
            'id' => 'shipment-id',
            'orderId' => 'order-id',
            'status' => 'submission_failed',
            'lastError' => [
                'code' => 'settings_incomplete',
                'message' => 'Nova Poshta refused payment control',
                'reason' => 'payment_control_unavailable',
            ],
        ]);

        $this->assertSame('settings_incomplete', $shipment->getLastError()?->getCode());
        $this->assertSame('payment_control_unavailable', $shipment->getLastError()?->getReason());
    }

    public function testFromArrayExpectsNullReasonWhenServiceOmitsIt(): void
    {
        $shipment = Shipment::fromArray([
            'id' => 'shipment-id',
            'orderId' => 'order-id',
            'status' => 'submission_failed',
            'lastError' => ['code' => 'carrier_error', 'message' => 'Some carrier error'],
        ]);

        $this->assertNull($shipment->getLastError()?->getReason());
    }
}
