<?php

/**
 * Description of ShipmentPickupPointParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;

class ShipmentPickupPointParams extends DTO
{
    protected string $id;

    protected ?string $number = null;

    protected ?string $type = null;

    protected ?string $name = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getName(): ?string
    {
        return $this->name;
    }
}
