<?php

/**
 * Description of ShippingPayerType.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingPayerType
{
    public const string SENDER = 'sender';

    public const string RECIPIENT = 'recipient';

    public const array ALL = [
        self::SENDER,
        self::RECIPIENT,
    ];
}
