<?php

/**
 * Description of ShippingPickupPointType.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingPickupPointType
{
    public const string BRANCH = 'branch';

    public const string CARGO_BRANCH = 'cargo_branch';

    public const string POSTOMAT = 'postomat';

    public const string PARCEL_SHOP = 'parcel_shop';

    public const array ALL = [
        self::BRANCH,
        self::CARGO_BRANCH,
        self::POSTOMAT,
        self::PARCEL_SHOP,
    ];
}
