<?php

/**
 * Description of UpsertOrderShipmentParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;

class UpsertOrderShipmentParams extends DTO
{
    protected string $accountId;

    protected string $companyId;

    protected string $companyAddressId;

    protected string $orderNumber;

    protected string $carrier;

    protected string $deliveryMode;

    protected ShipmentDestinationParams $destination;

    protected ShipmentRecipientParams $recipient;

    protected float $declaredValue;

    protected ?float $paymentControlAmount = null;

    protected ?string $payerType = null;

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getCompanyId(): string
    {
        return $this->companyId;
    }

    public function getCompanyAddressId(): string
    {
        return $this->companyAddressId;
    }

    public function getOrderNumber(): string
    {
        return $this->orderNumber;
    }

    public function getCarrier(): string
    {
        return $this->carrier;
    }

    public function getDeliveryMode(): string
    {
        return $this->deliveryMode;
    }

    public function getDestination(): ShipmentDestinationParams
    {
        return $this->destination;
    }

    public function getRecipient(): ShipmentRecipientParams
    {
        return $this->recipient;
    }

    public function getDeclaredValue(): float
    {
        return $this->declaredValue;
    }

    public function getPaymentControlAmount(): ?float
    {
        return $this->paymentControlAmount;
    }

    public function getPayerType(): ?string
    {
        return $this->payerType;
    }
}
