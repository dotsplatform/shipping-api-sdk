<?php

/**
 * Description of ShipmentEstimate.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;
use Dotsplatform\ShippingApiSdk\Entities\ShippingPayerType;

class ShipmentEstimate extends DTO
{
    protected float $cost = 0.0;

    protected string $currency = '';

    // Y-m-d in the carrier's timezone
    protected ?string $estimatedDeliveryDate = null;

    protected string $payerType = ShippingPayerType::RECIPIENT;

    public function getCost(): float
    {
        return $this->cost;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getEstimatedDeliveryDate(): ?string
    {
        return $this->estimatedDeliveryDate;
    }

    public function getPayerType(): string
    {
        return $this->payerType;
    }
}
