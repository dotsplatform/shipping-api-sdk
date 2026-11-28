<?php

/**
 * Description of EstimateShipmentParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;

class EstimateShipmentParams extends DTO
{
    protected string $companyAddressId;

    protected string $carrier;

    protected string $deliveryMode;

    protected ShipmentSettlementParams $settlement;

    protected float $declaredValue;

    protected ?float $paymentControlAmount = null;

    public function getCompanyAddressId(): string
    {
        return $this->companyAddressId;
    }

    public function getCarrier(): string
    {
        return $this->carrier;
    }

    public function getDeliveryMode(): string
    {
        return $this->deliveryMode;
    }

    public function getSettlement(): ShipmentSettlementParams
    {
        return $this->settlement;
    }

    public function getDeclaredValue(): float
    {
        return $this->declaredValue;
    }

    public function getPaymentControlAmount(): ?float
    {
        return $this->paymentControlAmount;
    }
}
