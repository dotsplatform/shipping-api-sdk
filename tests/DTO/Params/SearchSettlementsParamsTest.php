<?php

/**
 * Description of SearchSettlementsParamsTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\DTO\Params;

use Dotsplatform\ShippingApiSdk\DTO\Params\SearchSettlementsParams;
use PHPUnit\Framework\TestCase;

class SearchSettlementsParamsTest extends TestCase
{
    public function testToArrayExpectsNoLimitWhenItIsNotSet(): void
    {
        $params = SearchSettlementsParams::fromArray([
            'query' => 'київ',
        ]);

        $this->assertSame(['query' => 'київ'], $params->toArray());
    }
}
