<?php

/**
 * Description of SearchStreetsParamsTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\DTO\Params;

use Dotsplatform\ShippingApiSdk\DTO\Params\SearchStreetsParams;
use PHPUnit\Framework\TestCase;

class SearchStreetsParamsTest extends TestCase
{
    public function testToArrayExpectsNoLimitWhenItIsNotSet(): void
    {
        $params = SearchStreetsParams::fromArray([
            'settlementId' => 'settlement-ref',
            'query' => 'хрещ',
        ]);

        $this->assertSame(['settlementId' => 'settlement-ref', 'query' => 'хрещ'], $params->toArray());
    }
}
