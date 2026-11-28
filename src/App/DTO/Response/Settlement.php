<?php

/**
 * Description of Settlement.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class Settlement extends DTO
{
    protected string $id = '';

    protected string $name = '';

    protected string $label = '';

    protected string $region = '';

    protected string $area = '';

    protected bool $addressDeliveryAvailable = false;

    protected int $pickupPointsCount = 0;

    // carrier-specific references; send back unchanged with the pickup-point search, estimate and shipment
    protected array $carrierData = [];

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getRegion(): string
    {
        return $this->region;
    }

    public function getArea(): string
    {
        return $this->area;
    }

    public function isAddressDeliveryAvailable(): bool
    {
        return $this->addressDeliveryAvailable;
    }

    public function getPickupPointsCount(): int
    {
        return $this->pickupPointsCount;
    }

    public function getCarrierData(): array
    {
        return $this->carrierData;
    }
}
