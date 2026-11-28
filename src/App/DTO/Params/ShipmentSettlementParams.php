<?php

/**
 * Description of ShipmentSettlementParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;

class ShipmentSettlementParams extends DTO
{
    protected string $id;

    protected ?string $name = null;

    protected ?string $label = null;

    protected array $carrierData = [];

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function getCarrierData(): array
    {
        return $this->carrierData;
    }
}
