<?php

/**
 * Description of ShipmentUpdateResult.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class ShipmentUpdateResult extends DTO
{
    protected Shipment $shipment;

    // true when the carrier refused the update and the waybill is being re-created in the background
    protected bool $isRecreationQueued = false;

    public function getShipment(): Shipment
    {
        return $this->shipment;
    }

    public function isRecreationQueued(): bool
    {
        return $this->isRecreationQueued;
    }
}
