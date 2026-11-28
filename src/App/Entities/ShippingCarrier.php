<?php

/**
 * Description of ShippingCarrier.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingCarrier
{
    public const string NOVA_POSHTA = 'nova_poshta';

    public const string FAKE = 'fake';

    public const array ALL = [
        self::NOVA_POSHTA,
        self::FAKE,
    ];
}
