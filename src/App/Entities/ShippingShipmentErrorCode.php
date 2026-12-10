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

    public const string UPDATE_FAILED = 'update_failed';

    public const string RECREATE_FAILED = 'recreate_failed';

    public const string NOT_EDITABLE = 'not_editable';

    public const string POSTOMAT_SINGLE_SEAT = 'postomat_single_seat';

    public const string DELIVERY_MODE_DISABLED = 'delivery_mode_disabled';

    public const string RECREATE_CONFIRMATION_REQUIRED = 'recreate_confirmation_required';

    public const string IN_REGISTER = 'in_register';
}
