<?php

/**
 * Description of EstimateShipmentParamsTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\DTO\Params;

use Dotsplatform\ShippingApiSdk\DTO\Params\EstimateShipmentParams;
use PHPUnit\Framework\TestCase;

class EstimateShipmentParamsTest extends TestCase
{
    public function testToArrayExpectsNoSeatsKeyWhenSeatsAreNotGiven(): void
    {
        $params = EstimateShipmentParams::fromArray([
            'companyAddressId' => 'company-address-id',
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'settlement' => ['id' => 'settlement-ref'],
            'declaredValue' => 1250.0,
        ]);

        $this->assertArrayNotHasKey('seats', $params->toArray());
        $this->assertNull($params->getSeats());
    }

    public function testToArrayExpectsSeatRows(): void
    {
        $params = EstimateShipmentParams::fromArray([
            'companyAddressId' => 'company-address-id',
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'settlement' => ['id' => 'settlement-ref'],
            'declaredValue' => 1250.0,
            'seats' => [
                ['weightGrams' => 1500, 'lengthMm' => 300, 'widthMm' => 200, 'heightMm' => 100],
            ],
        ]);

        $this->assertSame(
            [['weightGrams' => 1500, 'lengthMm' => 300, 'widthMm' => 200, 'heightMm' => 100]],
            $params->toArray()['seats'],
        );
    }
}
