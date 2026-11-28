<?php

/**
 * Description of ShippingSenderPoint.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Common;

use Dots\Data\DTO;

class ShippingSenderPoint extends DTO
{
    protected string $settlementId;

    protected ?string $settlementLabel = null;

    protected string $pickupPointId;

    protected ?string $pickupPointLabel = null;

    protected array $carrierData = [];

    public function getSettlementId(): string
    {
        return $this->settlementId;
    }

    public function getSettlementLabel(): ?string
    {
        return $this->settlementLabel;
    }

    public function getPickupPointId(): string
    {
        return $this->pickupPointId;
    }

    public function getPickupPointLabel(): ?string
    {
        return $this->pickupPointLabel;
    }

    public function getCarrierData(): array
    {
        return $this->carrierData;
    }
}
