<?php

/**
 * Description of EstimateShipmentParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;
use Dotsplatform\ShippingApiSdk\DTO\Common\ShippingSeat;

class EstimateShipmentParams extends DTO
{
    protected string $companyAddressId;

    protected string $carrier;

    protected string $deliveryMode;

    protected ShipmentSettlementParams $settlement;

    protected float $declaredValue;

    protected ?float $paymentControlAmount = null;

    // null estimates one seat from the company default parcel
    /** @var array<mixed>|null ShippingSeat objects or `{weightGrams, lengthMm, widthMm, heightMm}` rows */
    protected ?array $seats = null;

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

    /**
     * @return ShippingSeat[]|null
     */
    public function getSeats(): ?array
    {
        if ($this->seats === null) {
            return null;
        }

        return ShippingSeat::fromList($this->seats);
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        unset($data['seats']);

        $seats = $this->getSeats();
        if ($seats === null) {
            return $data;
        }

        $data['seats'] = ShippingSeat::toRows($seats);

        return $data;
    }
}
