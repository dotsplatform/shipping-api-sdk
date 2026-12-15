<?php

/**
 * Description of ShippingIntegrationCheckItemReason.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingIntegrationCheckItemReason
{
    public const string INVALID_API_KEY = 'invalid_api_key';

    public const string NOT_SELECTED = 'not_selected';

    public const string NOT_FOUND = 'not_found';

    public const string PRIVATE_PERSON = 'private_person';

    public const string NOT_SET = 'not_set';

    public const string NO_ADDRESSES = 'no_addresses';

    public const string PAYMENT_CONTROL_UNAVAILABLE = 'payment_control_unavailable';

    public const string PAYMENT_CONTROL_DISABLED = 'payment_control_disabled';

    public const string NO_SENDER_CITY = 'no_sender_city';

    public const string PREVIOUS_CHECK_FAILED = 'previous_check_failed';

    public const string CARRIER_ERROR = 'carrier_error';
}
