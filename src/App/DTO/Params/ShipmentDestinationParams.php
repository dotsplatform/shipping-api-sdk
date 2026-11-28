<?php

/**
 * Description of ShipmentDestinationParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;

class ShipmentDestinationParams extends DTO
{
    protected ShipmentSettlementParams $settlement;

    // set for the pickup_point and postomat delivery modes
    protected ?ShipmentPickupPointParams $pickupPoint = null;

    // set for the address delivery mode
    protected ?ShipmentAddressParams $address = null;

    public function getSettlement(): ShipmentSettlementParams
    {
        return $this->settlement;
    }

    public function getPickupPoint(): ?ShipmentPickupPointParams
    {
        return $this->pickupPoint;
    }

    public function getAddress(): ?ShipmentAddressParams
    {
        return $this->address;
    }
}
