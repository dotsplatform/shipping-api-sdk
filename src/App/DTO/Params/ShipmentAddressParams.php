<?php

/**
 * Description of ShipmentAddressParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;

class ShipmentAddressParams extends DTO
{
    protected string $streetId;

    protected string $streetName;

    protected string $house;

    protected ?string $flat = null;

    public function getStreetId(): string
    {
        return $this->streetId;
    }

    public function getStreetName(): string
    {
        return $this->streetName;
    }

    public function getHouse(): string
    {
        return $this->house;
    }

    public function getFlat(): ?string
    {
        return $this->flat;
    }
}
