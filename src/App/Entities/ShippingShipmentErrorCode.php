<?php

/**
 * Description of ShippingShipmentErrorCode.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

/**
 * Codes the service writes into Shipment::lastError. Submission failures from the carrier keep the carrier's own codes.
 */
abstract class ShippingShipmentErrorCode
{
    public const string SETTINGS_INCOMPLETE = 'settings_incomplete';

    public const string INVALID_SHIPMENT_DATA = 'invalid_shipment_data';

    public const string CARRIER_ERROR = 'carrier_error';

    public const string TEST_DELETE_FAILED = 'test_delete_failed';

    public const string CANCEL_FAILED = 'cancel_failed';
}
