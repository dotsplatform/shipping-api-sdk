<?php

/**
 * Description of ShippingShipmentErrorReason.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingShipmentErrorReason
{
    public const string PAYMENT_CONTROL_UNAVAILABLE = 'payment_control_unavailable';
}
