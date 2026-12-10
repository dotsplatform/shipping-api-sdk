<?php

/**
 * Description of ShippingDocumentType.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingDocumentType
{
    public const string WAYBILL_A4 = 'waybill_a4';

    public const string MARKING_85X85 = 'marking_85x85';

    public const string MARKING_100X100 = 'marking_100x100';

    public const array ALL = [
        self::WAYBILL_A4,
        self::MARKING_85X85,
        self::MARKING_100X100,
    ];
}
