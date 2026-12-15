<?php

/**
 * Description of ShippingIntegrationCheckItemStatus.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingIntegrationCheckItemStatus
{
    public const string OK = 'ok';

    public const string FAILED = 'failed';

    public const string WARNING = 'warning';

    public const string SKIPPED = 'skipped';
}
