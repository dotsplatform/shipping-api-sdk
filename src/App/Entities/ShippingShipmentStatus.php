<?php

/**
 * Description of ShippingShipmentStatus.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Entities;

abstract class ShippingShipmentStatus
{
    public const string PENDING = 'pending';

    public const string SUBMISSION_FAILED = 'submission_failed';

    public const string CREATED = 'created';

    public const string IN_TRANSIT = 'in_transit';

    public const string AWAITING_PICKUP = 'awaiting_pickup';

    public const string DELIVERED = 'delivered';

    public const string RETURNED = 'returned';

    public const string CANCELLED = 'cancelled';

    public const string PROBLEM = 'problem';

    public const string TEST_DELETED = 'test_deleted';

    public const string DELETED = 'deleted';

    public const string RECREATING = 'recreating';

    public const array ALL = [
        self::PENDING,
        self::SUBMISSION_FAILED,
        self::CREATED,
        self::IN_TRANSIT,
        self::AWAITING_PICKUP,
        self::DELIVERED,
        self::RETURNED,
        self::CANCELLED,
        self::PROBLEM,
        self::TEST_DELETED,
        self::DELETED,
        self::RECREATING,
    ];

    public const array FINAL_STATUSES = [
        self::DELIVERED,
        self::RETURNED,
        self::CANCELLED,
        self::TEST_DELETED,
    ];
}
