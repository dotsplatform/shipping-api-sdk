<?php

/**
 * Description of UpdateOrderShipmentParamsTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\DTO\Params;

use Dotsplatform\ShippingApiSdk\DTO\Common\ShippingSeat;
use Dotsplatform\ShippingApiSdk\DTO\Params\UpdateOrderShipmentParams;
use PHPUnit\Framework\TestCase;

class UpdateOrderShipmentParamsTest extends TestCase
{
    public function testToRequestBodyExpectsEmptyBodyWhenNothingIsGiven(): void
    {
        $this->assertSame([], UpdateOrderShipmentParams::fromArray([])->toRequestBody());
    }

    public function testToRequestBodyExpectsEveryGivenGroup(): void
    {
        $params = UpdateOrderShipmentParams::fromArray([
            'seats' => [
                ShippingSeat::fromArray(['weightGrams' => 1500, 'lengthMm' => 300, 'widthMm' => 200, 'heightMm' => 100]),
            ],
            'recipient' => [
                'lastName' => 'Шевченко',
                'firstName' => 'Тарас',
                'middleName' => 'Григорович',
                'phone' => '380631234567',
            ],
            'deliveryMode' => 'address',
            'destination' => [
                'settlement' => ['id' => 'settlement-ref', 'name' => 'Київ', 'label' => 'м. Київ'],
                'address' => ['streetId' => 'street-ref', 'streetName' => 'вул. Хрещатик', 'house' => '1'],
            ],
            'declaredValue' => 1250.5,
            'paymentControlAmount' => 1250.5,
        ]);

        $this->assertSame([
            'seats' => [
                ['weightGrams' => 1500, 'lengthMm' => 300, 'widthMm' => 200, 'heightMm' => 100],
            ],
            'recipient' => [
                'lastName' => 'Шевченко',
                'firstName' => 'Тарас',
                'middleName' => 'Григорович',
                'phone' => '380631234567',
            ],
            'deliveryMode' => 'address',
            'destination' => [
                'settlement' => [
                    'id' => 'settlement-ref',
                    'name' => 'Київ',
                    'label' => 'м. Київ',
                    'carrierData' => [],
                ],
                'pickupPoint' => null,
                'address' => [
                    'streetId' => 'street-ref',
                    'streetName' => 'вул. Хрещатик',
                    'house' => '1',
                    'flat' => null,
                ],
            ],
            'declaredValue' => 1250.5,
            'paymentControlAmount' => 1250.5,
        ], $params->toRequestBody());
    }

    public function testToRequestBodyExpectsNullPaymentControlAmountWhenItIsCleared(): void
    {
        $params = UpdateOrderShipmentParams::fromArray([
            'paymentControlAmount' => null,
            'hasPaymentControlAmount' => true,
        ]);

        $this->assertSame(['paymentControlAmount' => null], $params->toRequestBody());
    }

    public function testToRequestBodyExpectsConfirmRecreateOnlyWhenConfirmed(): void
    {
        $confirmedParams = UpdateOrderShipmentParams::fromArray(['declaredValue' => 900.0, 'confirmRecreate' => true]);
        $defaultParams = UpdateOrderShipmentParams::fromArray(['declaredValue' => 900.0]);

        $this->assertSame(['declaredValue' => 900.0, 'confirmRecreate' => true], $confirmedParams->toRequestBody());
        $this->assertTrue($confirmedParams->isRecreateConfirmed());
        $this->assertSame(['declaredValue' => 900.0], $defaultParams->toRequestBody());
        $this->assertFalse($defaultParams->isRecreateConfirmed());
    }

    public function testToRequestBodyExpectsNoPaymentControlAmountWhenItIsNotGiven(): void
    {
        $params = UpdateOrderShipmentParams::fromArray([
            'declaredValue' => 900.0,
        ]);

        $this->assertArrayNotHasKey('paymentControlAmount', $params->toRequestBody());
    }
}
