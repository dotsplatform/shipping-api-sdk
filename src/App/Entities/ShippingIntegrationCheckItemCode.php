<?php

/**
 * Description of ShippingIntegrationCheckItemCode.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingIntegrationCheckItemCode
{
    public const string API_KEY = 'api_key';

    public const string SENDER_COUNTERPARTY = 'sender_counterparty';

    public const string SENDER_TYPE = 'sender_type';

    public const string CONTACT_PERSON = 'contact_person';

    public const string SENDER_POINT = 'sender_point';

    public const string PAYMENT_CONTROL = 'payment_control';
}
