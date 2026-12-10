<?php

/**
 * Description of ShippingShipmentEditUnavailableReason.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingShipmentEditUnavailableReason
{
    public const string NOT_CREATED = 'not_created';

    public const string HANDED_OVER = 'handed_over';

    public const string TEST_MODE = 'test_mode';

    public const string FINISHED = 'finished';

    public const string RECREATING = 'recreating';

    public const string IN_REGISTER = 'in_register';

    public const string DELETED = 'deleted';

    public const array ALL = [
        self::NOT_CREATED,
        self::HANDED_OVER,
        self::TEST_MODE,
        self::FINISHED,
        self::RECREATING,
        self::IN_REGISTER,
        self::DELETED,
    ];
}
