<?php

/**
 * Description of SearchPickupPointsParamsTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\DTO\Params;

use Dotsplatform\ShippingApiSdk\DTO\Params\SearchPickupPointsParams;
use PHPUnit\Framework\TestCase;

class SearchPickupPointsParamsTest extends TestCase
{
    public function testToArrayExpectsOnlyFilledFilters(): void
    {
        $params = SearchPickupPointsParams::fromArray([
            'settlementId' => 'settlement-ref',
        ]);

        $this->assertSame(['settlementId' => 'settlement-ref'], $params->toArray());
    }
}
