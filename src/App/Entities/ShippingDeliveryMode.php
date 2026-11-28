<?php

/**
 * Description of ShippingDeliveryMode.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingDeliveryMode
{
    public const string PICKUP_POINT = 'pickup_point';

    public const string POSTOMAT = 'postomat';

    public const string ADDRESS = 'address';

    public const array ALL = [
        self::PICKUP_POINT,
        self::POSTOMAT,
        self::ADDRESS,
    ];
}
