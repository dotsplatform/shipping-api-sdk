<?php

/**
 * Description of ShippingApiErrorCode.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingApiErrorCode
{
    public const string UNSUPPORTED_CARRIER = 'unsupported_carrier';

    public const string NOT_FOUND = 'not_found';

    public const string INVALID_CREDENTIALS = 'invalid_credentials';

    public const string SETTINGS_INCOMPLETE = 'settings_incomplete';

    public const string CARRIER_ERROR = 'carrier_error';

    public const string VALIDATION_FAILED = 'validation_failed';

    public const string INVALID_SHIPMENT_DATA = 'invalid_shipment_data';

    public const string NOT_EDITABLE = 'not_editable';

    public const string NOT_DELETABLE = 'not_deletable';

    public const string NOT_PRINTABLE = 'not_printable';

    public const string NOT_REGISTRABLE = 'not_registrable';

    public const string UPDATE_FAILED = 'update_failed';

    public const string RECREATE_CONFIRMATION_REQUIRED = 'recreate_confirmation_required';

    public const string IN_REGISTER = 'in_register';
}
