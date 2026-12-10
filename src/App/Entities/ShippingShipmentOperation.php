<?php

/**
 * Description of ShippingShipmentOperation.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingShipmentOperation
{
    public const string CREATE = 'create';

    public const string UPDATE = 'update';

    public const string DELETE = 'delete';

    public const string REFRESH = 'refresh';

    public const string PRINT = 'print';

    public const string REMOVE_FROM_REGISTER = 'remove_from_register';

    public const array ALL = [
        self::CREATE,
        self::UPDATE,
        self::DELETE,
        self::REFRESH,
        self::PRINT,
        self::REMOVE_FROM_REGISTER,
    ];
}
